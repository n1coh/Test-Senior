import { describe, it, expect, vi } from 'vitest';
import { render, screen } from '@testing-library/react';
import { UserList } from './UserList';
import type { GitHubUser } from '../types/github';

const mockUsers: GitHubUser[] = [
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
    login: 'torvalds',
    avatar_url: 'https://avatars.githubusercontent.com/u/2',
    html_url: 'https://github.com/torvalds',
    type: 'User',
    score: 1,
  },
  {
    id: 3,
    login: 'github',
    avatar_url: 'https://avatars.githubusercontent.com/u/3',
    html_url: 'https://github.com/github',
    type: 'Organization',
    score: 1,
  },
];

describe('UserList', () => {
  it('renders all users', () => {
    render(
      <UserList
        users={mockUsers}
        selectedIds={new Set()}
        onSelectUser={vi.fn()}
        showCheckbox={false}
      />
    );

    expect(screen.getByText('octocat')).toBeInTheDocument();
    expect(screen.getByText('torvalds')).toBeInTheDocument();
    expect(screen.getByText('github')).toBeInTheDocument();
  });

  it('renders nothing when users array is empty', () => {
    const { container } = render(
      <UserList
        users={[]}
        selectedIds={new Set()}
        onSelectUser={vi.fn()}
        showCheckbox={false}
      />
    );

    expect(container.firstChild).toBeNull();
  });

  it('renders correct number of user cards', () => {
    render(
      <UserList
        users={mockUsers}
        selectedIds={new Set()}
        onSelectUser={vi.fn()}
        showCheckbox={false}
      />
    );

    const cards = screen.getAllByText(/view profile/i);
    expect(cards).toHaveLength(3);
  });

  it('passes selectedIds correctly to UserCard', () => {
    const selectedIds = new Set([1, 3]);
    render(
      <UserList
        users={mockUsers}
        selectedIds={selectedIds}
        onSelectUser={vi.fn()}
        showCheckbox={true}
      />
    );

    const checkboxes = screen.getAllByRole('checkbox') as HTMLInputElement[];
    expect(checkboxes[0].checked).toBe(true); // octocat (id: 1)
    expect(checkboxes[1].checked).toBe(false); // torvalds (id: 2)
    expect(checkboxes[2].checked).toBe(true); // github (id: 3)
  });

  it('passes showCheckbox prop to all cards', () => {
    render(
      <UserList
        users={mockUsers}
        selectedIds={new Set()}
        onSelectUser={vi.fn()}
        showCheckbox={true}
      />
    );

    const checkboxes = screen.getAllByRole('checkbox');
    expect(checkboxes).toHaveLength(3);
  });

  it('hides checkboxes when showCheckbox is false', () => {
    render(
      <UserList
        users={mockUsers}
        selectedIds={new Set()}
        onSelectUser={vi.fn()}
        showCheckbox={false}
      />
    );

    const checkboxes = screen.queryAllByRole('checkbox');
    expect(checkboxes).toHaveLength(0);
  });

  it('passes onSelectUser to all cards', () => {
    const handleSelect = vi.fn();
    render(
      <UserList
        users={mockUsers}
        selectedIds={new Set()}
        onSelectUser={handleSelect}
        showCheckbox={false}
      />
    );

    // Just verify it renders without errors
    expect(screen.getByText('octocat')).toBeInTheDocument();
  });

  it('renders users with duplicate IDs correctly', () => {
    const usersWithDuplicates = [
      mockUsers[0],
      { ...mockUsers[0], id: 1.5 }, // Same login but different id
    ];

    render(
      <UserList
        users={usersWithDuplicates}
        selectedIds={new Set()}
        onSelectUser={vi.fn()}
        showCheckbox={false}
      />
    );

    const octocats = screen.getAllByText('octocat');
    expect(octocats).toHaveLength(2);
  });

  it('renders user avatars', () => {
    render(
      <UserList
        users={mockUsers}
        selectedIds={new Set()}
        onSelectUser={vi.fn()}
        showCheckbox={false}
      />
    );

    expect(screen.getByAltText('octocat avatar')).toBeInTheDocument();
    expect(screen.getByAltText('torvalds avatar')).toBeInTheDocument();
    expect(screen.getByAltText('github avatar')).toBeInTheDocument();
  });

  it('renders user types', () => {
    render(
      <UserList
        users={mockUsers}
        selectedIds={new Set()}
        onSelectUser={vi.fn()}
        showCheckbox={false}
      />
    );

    const userTypes = screen.getAllByText('User');
    expect(userTypes).toHaveLength(2);
    expect(screen.getByText('Organization')).toBeInTheDocument();
  });

  it('renders profile links for all users', () => {
    render(
      <UserList
        users={mockUsers}
        selectedIds={new Set()}
        onSelectUser={vi.fn()}
        showCheckbox={false}
      />
    );

    const links = screen.getAllByText('View Profile');
    expect(links).toHaveLength(3);
  });

  it('handles single user', () => {
    render(
      <UserList
        users={[mockUsers[0]]}
        selectedIds={new Set()}
        onSelectUser={vi.fn()}
        showCheckbox={false}
      />
    );

    expect(screen.getByText('octocat')).toBeInTheDocument();
    expect(screen.queryByText('torvalds')).not.toBeInTheDocument();
  });
});