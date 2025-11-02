import type { GitHubSearchResponse } from '../types/github';

const API_BASE_URL = 'https://api.github.com';

export class GitHubApiError extends Error {
  constructor(
    message: string,
    public statusCode?: number,
    public isRateLimit = false
  ) {
    super(message);
    this.name = 'GitHubApiError';
  }
}

export async function searchUsers(query: string): Promise<GitHubSearchResponse> {
  if (!query.trim()) {
    return {
      total_count: 0,
      incomplete_results: false,
      items: [],
    };
  }

  try {
    const response = await fetch(
      `${API_BASE_URL}/search/users?q=${encodeURIComponent(query)}`
    );

    // Handle rate limiting
    if (response.status === 403) {
      const rateLimitRemaining = response.headers.get('X-RateLimit-Remaining');
      if (rateLimitRemaining === '0') {
        const resetTime = response.headers.get('X-RateLimit-Reset');
        const resetDate = resetTime
          ? new Date(parseInt(resetTime) * 1000)
          : new Date();

        throw new GitHubApiError(
          `API rate limit exceeded. Try again after ${resetDate.toLocaleTimeString()}`,
          403,
          true
        );
      }
    }

    if (!response.ok) {
      throw new GitHubApiError(
        `GitHub API error: ${response.statusText}`,
        response.status
      );
    }

    const data: GitHubSearchResponse = await response.json();
    return data;
  } catch (error) {
    if (error instanceof GitHubApiError) {
      throw error;
    }

    // Network or other errors
    throw new GitHubApiError(
      error instanceof Error ? error.message : 'An unknown error occurred'
    );
  }
}