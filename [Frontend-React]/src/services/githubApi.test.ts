import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest';
import { searchUsers, GitHubApiError } from './githubApi';
import type { GitHubSearchResponse } from '../types/github';

// Mock fetch globally
const mockFetch = vi.fn();
global.fetch = mockFetch;

describe('githubApi', () => {
  beforeEach(() => {
    mockFetch.mockClear();
  });

  afterEach(() => {
    vi.restoreAllMocks();
  });

  describe('searchUsers', () => {
    const mockResponse: GitHubSearchResponse = {
      total_count: 2,
      incomplete_results: false,
      items: [
        {
          id: 1,
          login: 'octocat',
          avatar_url: 'https://avatars.githubusercontent.com/u/1',
          html_url: 'https://github.com/octocat',
          type: 'User',
          score: 1,
        },
        {
          id: 2,
          login: 'octopus',
          avatar_url: 'https://avatars.githubusercontent.com/u/2',
          html_url: 'https://github.com/octopus',
          type: 'User',
          score: 0.9,
        },
      ],
    };

    it('returns empty result for empty query', async () => {
      const result = await searchUsers('');
      expect(result).toEqual({
        total_count: 0,
        incomplete_results: false,
        items: [],
      });
      expect(mockFetch).not.toHaveBeenCalled();
    });

    it('returns empty result for whitespace query', async () => {
      const result = await searchUsers('   ');
      expect(result).toEqual({
        total_count: 0,
        incomplete_results: false,
        items: [],
      });
      expect(mockFetch).not.toHaveBeenCalled();
    });

    it('makes correct API call', async () => {
      mockFetch.mockResolvedValueOnce({
        ok: true,
        status: 200,
        headers: new Headers(),
        json: async () => mockResponse,
      });

      await searchUsers('octo');

      expect(mockFetch).toHaveBeenCalledWith(
        'https://api.github.com/search/users?q=octo'
      );
    });

    it('encodes query parameters correctly', async () => {
      mockFetch.mockResolvedValueOnce({
        ok: true,
        status: 200,
        headers: new Headers(),
        json: async () => mockResponse,
      });

      await searchUsers('hello world');

      expect(mockFetch).toHaveBeenCalledWith(
        'https://api.github.com/search/users?q=hello%20world'
      );
    });

    it('returns parsed response data', async () => {
      mockFetch.mockResolvedValueOnce({
        ok: true,
        status: 200,
        headers: new Headers(),
        json: async () => mockResponse,
      });

      const result = await searchUsers('octo');

      expect(result).toEqual(mockResponse);
      expect(result.items).toHaveLength(2);
      expect(result.items[0].login).toBe('octocat');
    });

    it('handles rate limit error with reset time', async () => {
      const resetTime = Math.floor(Date.now() / 1000) + 3600; // 1 hour from now
      mockFetch.mockResolvedValueOnce({
        ok: false,
        status: 403,
        statusText: 'Forbidden',
        headers: new Headers({
          'X-RateLimit-Remaining': '0',
          'X-RateLimit-Reset': resetTime.toString(),
        }),
        json: async () => ({}),
      });

      try {
        await searchUsers('octo');
        // Should not reach here
        expect.fail('Should have thrown an error');
      } catch (error) {
        expect(error).toBeInstanceOf(GitHubApiError);
        if (error instanceof GitHubApiError) {
          expect(error.isRateLimit).toBe(true);
          expect(error.message).toContain('rate limit');
        }
      }
    });

    it('handles 403 error that is not rate limit', async () => {
      mockFetch.mockResolvedValueOnce({
        ok: false,
        status: 403,
        statusText: 'Forbidden',
        headers: new Headers({
          'X-RateLimit-Remaining': '10',
        }),
        json: async () => ({}),
      });

      await expect(searchUsers('octo')).rejects.toThrow(GitHubApiError);
    });

    it('handles 404 error', async () => {
      mockFetch.mockResolvedValueOnce({
        ok: false,
        status: 404,
        statusText: 'Not Found',
        headers: new Headers(),
        json: async () => ({}),
      });

      await expect(searchUsers('octo')).rejects.toThrow('GitHub API error: Not Found');
    });

    it('handles 500 error', async () => {
      mockFetch.mockResolvedValueOnce({
        ok: false,
        status: 500,
        statusText: 'Internal Server Error',
        headers: new Headers(),
        json: async () => ({}),
      });

      await expect(searchUsers('octo')).rejects.toThrow('GitHub API error: Internal Server Error');
    });

    it('handles network error', async () => {
      mockFetch.mockRejectedValueOnce(new Error('Network error'));

      await expect(searchUsers('octo')).rejects.toThrow('Network error');
    });

    it('handles unknown error', async () => {
      mockFetch.mockRejectedValueOnce('Unknown error');

      await expect(searchUsers('octo')).rejects.toThrow('An unknown error occurred');
    });

    it('handles successful response with no results', async () => {
      mockFetch.mockResolvedValueOnce({
        ok: true,
        status: 200,
        headers: new Headers(),
        json: async () => ({
          total_count: 0,
          incomplete_results: false,
          items: [],
        }),
      });

      const result = await searchUsers('nonexistentuser12345');

      expect(result.total_count).toBe(0);
      expect(result.items).toHaveLength(0);
    });

    it('handles incomplete results', async () => {
      mockFetch.mockResolvedValueOnce({
        ok: true,
        status: 200,
        headers: new Headers(),
        json: async () => ({
          ...mockResponse,
          incomplete_results: true,
        }),
      });

      const result = await searchUsers('octo');

      expect(result.incomplete_results).toBe(true);
    });

    it('handles special characters in query', async () => {
      mockFetch.mockResolvedValueOnce({
        ok: true,
        status: 200,
        headers: new Headers(),
        json: async () => mockResponse,
      });

      await searchUsers('user@example.com');

      expect(mockFetch).toHaveBeenCalledWith(
        'https://api.github.com/search/users?q=user%40example.com'
      );
    });
  });

  describe('GitHubApiError', () => {
    it('creates error with message only', () => {
      const error = new GitHubApiError('Test error');
      expect(error.message).toBe('Test error');
      expect(error.statusCode).toBeUndefined();
      expect(error.isRateLimit).toBe(false);
      expect(error.name).toBe('GitHubApiError');
    });

    it('creates error with status code', () => {
      const error = new GitHubApiError('Test error', 404);
      expect(error.message).toBe('Test error');
      expect(error.statusCode).toBe(404);
      expect(error.isRateLimit).toBe(false);
    });

    it('creates rate limit error', () => {
      const error = new GitHubApiError('Rate limit exceeded', 403, true);
      expect(error.message).toBe('Rate limit exceeded');
      expect(error.statusCode).toBe(403);
      expect(error.isRateLimit).toBe(true);
    });

    it('is instance of Error', () => {
      const error = new GitHubApiError('Test error');
      expect(error instanceof Error).toBe(true);
      expect(error instanceof GitHubApiError).toBe(true);
    });
  });
});