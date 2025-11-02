import { describe, it, expect, vi, beforeEach, afterEach } from 'vitest';
import { render, screen, waitFor } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import App from './App';
import * as githubApi from './services/githubApi';
import type { GitHubSearchResponse } from './types/github';

// Mock the GitHub API
vi.mock('./services/githubApi');

const mockSearchUsers = vi.mocked(githubApi.searchUsers);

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

describe('App', () => {
  beforeEach(() => {
    vi.clearAllMocks();
  });

  afterEach(() => {
    vi.restoreAllMocks();
  });

  it('renders the app title', () => {
    render(<App />);
    expect(screen.getByText('GitHub User Search')).toBeInTheDocument();
  });

  it('renders the search input', () => {
    render(<App />);
    expect(screen.getByPlaceholderText('Search GitHub users...')).toBeInTheDocument();
  });

  it('renders edit mode toggle button', () => {
    render(<App />);
    expect(screen.getByText('Edit Mode')).toBeInTheDocument();
  });

  it('toggles edit mode when button is clicked', async () => {
    const user = userEvent.setup();
    render(<App />);

    const toggleButton = screen.getByText('Edit Mode');
    expect(toggleButton).not.toHaveClass('active');

    await user.click(toggleButton);
    expect(screen.getByText('Exit Edit Mode')).toBeInTheDocument();

    await user.click(screen.getByText('Exit Edit Mode'));
    expect(screen.getByText('Edit Mode')).toBeInTheDocument();
  });

  it('searches for users when typing', async () => {
    const user = userEvent.setup();
    mockSearchUsers.mockResolvedValue(mockResponse);

    render(<App />);

    const searchInput = screen.getByPlaceholderText('Search GitHub users...');
    await user.type(searchInput, 'octo');

    // Wait for debounce and API call
    await waitFor(
      () => {
        expect(mockSearchUsers).toHaveBeenCalledWith('octo');
      },
      { timeout: 1000 }
    );
  });

  it('displays search results', async () => {
    const user = userEvent.setup();
    mockSearchUsers.mockResolvedValue(mockResponse);

    render(<App />);

    const searchInput = screen.getByPlaceholderText('Search GitHub users...');
    await user.type(searchInput, 'octo');

    await waitFor(
      () => {
        expect(screen.getByText('octocat')).toBeInTheDocument();
      },
      { timeout: 1000 }
    );
  });

  it('displays no results message when search returns empty', async () => {
    const user = userEvent.setup();
    mockSearchUsers.mockResolvedValue({
      total_count: 0,
      incomplete_results: false,
      items: [],
    });

    render(<App />);

    const searchInput = screen.getByPlaceholderText('Search GitHub users...');
    await user.type(searchInput, 'nonexistent');

    await waitFor(
      () => {
        expect(screen.getByText(/no users found/i)).toBeInTheDocument();
      },
      { timeout: 1000 }
    );
  });

  it('displays error message on API failure', async () => {
    const user = userEvent.setup();
    mockSearchUsers.mockRejectedValue(new Error('API Error'));

    render(<App />);

    const searchInput = screen.getByPlaceholderText('Search GitHub users...');
    await user.type(searchInput, 'octo');

    await waitFor(
      () => {
        expect(screen.getByText(/an unexpected error occurred/i)).toBeInTheDocument();
      },
      { timeout: 1000 }
    );
  });

  it('shows action bar in edit mode with results', async () => {
    const user = userEvent.setup();
    mockSearchUsers.mockResolvedValue(mockResponse);

    render(<App />);

    const searchInput = screen.getByPlaceholderText('Search GitHub users...');
    await user.type(searchInput, 'octo');

    await waitFor(
      () => {
        expect(screen.getByText('octocat')).toBeInTheDocument();
      },
      { timeout: 1000 }
    );

    await user.click(screen.getByText('Edit Mode'));

    await waitFor(() => {
      expect(screen.getByText(/select all/i)).toBeInTheDocument();
    });
  });

  it('hides checkboxes when edit mode is off', async () => {
    const user = userEvent.setup();
    mockSearchUsers.mockResolvedValue(mockResponse);

    render(<App />);

    const searchInput = screen.getByPlaceholderText('Search GitHub users...');
    await user.type(searchInput, 'octo');

    await waitFor(
      () => {
        expect(screen.getByText('octocat')).toBeInTheDocument();
      },
      { timeout: 1000 }
    );

    expect(screen.queryByRole('checkbox')).not.toBeInTheDocument();
  });

  it('shows checkboxes when edit mode is on', async () => {
    const user = userEvent.setup();
    mockSearchUsers.mockResolvedValue(mockResponse);

    render(<App />);

    const searchInput = screen.getByPlaceholderText('Search GitHub users...');
    await user.type(searchInput, 'octo');

    await waitFor(
      () => {
        expect(screen.getByText('octocat')).toBeInTheDocument();
      },
      { timeout: 1000 }
    );

    await user.click(screen.getByText('Edit Mode'));

    await waitFor(() => {
      const checkboxes = screen.getAllByRole('checkbox');
      expect(checkboxes.length).toBeGreaterThan(0);
    });
  });

});