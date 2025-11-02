export interface GitHubUser {
  id: number;
  login: string;
  avatar_url: string;
  html_url: string;
  type: string;
  score: number;
}

export interface GitHubSearchResponse {
  total_count: number;
  incomplete_results: boolean;
  items: GitHubUser[];
}

export interface RateLimitError {
  message: string;
  documentation_url: string;
}

export interface SearchState {
  users: GitHubUser[];
  loading: boolean;
  error: string | null;
  rateLimit: boolean;
}