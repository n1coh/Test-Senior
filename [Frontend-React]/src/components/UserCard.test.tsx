import { describe, it, expect, vi } from 'vitest';
import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { UserCard } from './UserCard';
import type { GitHubUser } from '../types/github';

const mockUser: GitHubUser = {
  id: 1,
  login: 'octocat',
  avatar_url: 'https://avatars.githubusercontent.com/u/583231',
  html_url: 'https://github.com/octocat',
  type: 'User',
  score: 1,
};

describe('UserCard', () => {
  it('renders user information', () => {
    render(
      <UserCard
        user={mockUser}
        isSelected={false}
        onSelect={vi.fn()}
        showCheckbox={false}
      />
    );

    expect(screen.getByText('octocat')).toBeInTheDocument();
    expect(screen.getByText('User')).toBeInTheDocument();
    expect(screen.getByAltText('octocat avatar')).toBeInTheDocument();
  });

  it('displays avatar image with correct src', () => {
    render(
      <UserCard
        user={mockUser}
        isSelected={false}
        onSelect={vi.fn()}
        showCheckbox={false}
      />
    );

    const avatar = screen.getByAltText('octocat avatar') as HTMLImageElement;
    expect(avatar.src).toBe(mockUser.avatar_url);
  });

  it('renders profile link with correct href', () => {
    render(
      <UserCard
        user={mockUser}
        isSelected={false}
        onSelect={vi.fn()}
        showCheckbox={false}
      />
    );

    const link = screen.getByText('View Profile') as HTMLAnchorElement;
    expect(link.href).toBe(mockUser.html_url);
    expect(link.target).toBe('_blank');
    expect(link.rel).toBe('noopener noreferrer');
  });

  it('shows checkbox when showCheckbox is true', () => {
    render(
      <UserCard
        user={mockUser}
        isSelected={false}
        onSelect={vi.fn()}
        showCheckbox={true}
      />
    );

    const checkbox = screen.getByRole('checkbox', { name: /select octocat/i });
    expect(checkbox).toBeInTheDocument();
  });

  it('hides checkbox when showCheckbox is false', () => {
    render(
      <UserCard
        user={mockUser}
        isSelected={false}
        onSelect={vi.fn()}
        showCheckbox={false}
      />
    );

    const checkbox = screen.queryByRole('checkbox');
    expect(checkbox).not.toBeInTheDocument();
  });

  it('checkbox is checked when isSelected is true', () => {
    render(
      <UserCard
        user={mockUser}
        isSelected={true}
        onSelect={vi.fn()}
        showCheckbox={true}
      />
    );

    const checkbox = screen.getByRole('checkbox') as HTMLInputElement;
    expect(checkbox.checked).toBe(true);
  });

  it('checkbox is unchecked when isSelected is false', () => {
    render(
      <UserCard
        user={mockUser}
        isSelected={false}
        onSelect={vi.fn()}
        showCheckbox={true}
      />
    );

    const checkbox = screen.getByRole('checkbox') as HTMLInputElement;
    expect(checkbox.checked).toBe(false);
  });

  it('calls onSelect when checkbox is clicked', async () => {
    const user = userEvent.setup();
    const handleSelect = vi.fn();
    render(
      <UserCard
        user={mockUser}
        isSelected={false}
        onSelect={handleSelect}
        showCheckbox={true}
      />
    );

    const checkbox = screen.getByRole('checkbox');
    await user.click(checkbox);

    expect(handleSelect).toHaveBeenCalledWith(mockUser.id);
  });

  it('applies selected class when isSelected is true', () => {
    const { container } = render(
      <UserCard
        user={mockUser}
        isSelected={true}
        onSelect={vi.fn()}
        showCheckbox={true}
      />
    );

    const card = container.querySelector('.user-card');
    expect(card).toHaveClass('selected');
  });

  it('does not apply selected class when isSelected is false', () => {
    const { container } = render(
      <UserCard
        user={mockUser}
        isSelected={false}
        onSelect={vi.fn()}
        showCheckbox={true}
      />
    );

    const card = container.querySelector('.user-card');
    expect(card).not.toHaveClass('selected');
  });

  it('renders different user types correctly', () => {
    const orgUser: GitHubUser = { ...mockUser, type: 'Organization' };
    render(
      <UserCard
        user={orgUser}
        isSelected={false}
        onSelect={vi.fn()}
        showCheckbox={false}
      />
    );

    expect(screen.getByText('Organization')).toBeInTheDocument();
  });

  it('avatar has lazy loading attribute', () => {
    render(
      <UserCard
        user={mockUser}
        isSelected={false}
        onSelect={vi.fn()}
        showCheckbox={false}
      />
    );

    const avatar = screen.getByAltText('octocat avatar');
    expect(avatar).toHaveAttribute('loading', 'lazy');
  });
});