import { describe, it, expect, vi } from 'vitest';
import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { SearchInput } from './SearchInput';

describe('SearchInput', () => {
  it('renders with placeholder text', () => {
    render(<SearchInput value="" onChange={vi.fn()} />);
    expect(screen.getByPlaceholderText('Search GitHub users...')).toBeInTheDocument();
  });

  it('displays the current value', () => {
    render(<SearchInput value="test query" onChange={vi.fn()} />);
    const input = screen.getByPlaceholderText('Search GitHub users...') as HTMLInputElement;
    expect(input.value).toBe('test query');
  });

  it('calls onChange when user types', async () => {
    const user = userEvent.setup();
    const handleChange = vi.fn();
    render(<SearchInput value="" onChange={handleChange} />);

    const input = screen.getByPlaceholderText('Search GitHub users...');
    await user.type(input, 'octocat');

    expect(handleChange).toHaveBeenCalled();
    expect(handleChange).toHaveBeenCalledWith('o');
  });

  it('can be disabled', () => {
    render(<SearchInput value="" onChange={vi.fn()} disabled />);
    const input = screen.getByPlaceholderText('Search GitHub users...') as HTMLInputElement;
    expect(input).toBeDisabled();
  });

  it('is not disabled by default', () => {
    render(<SearchInput value="" onChange={vi.fn()} />);
    const input = screen.getByPlaceholderText('Search GitHub users...') as HTMLInputElement;
    expect(input).not.toBeDisabled();
  });

  it('handles empty input', async () => {
    const user = userEvent.setup();
    const handleChange = vi.fn();
    render(<SearchInput value="test" onChange={handleChange} />);

    const input = screen.getByPlaceholderText('Search GitHub users...');
    await user.clear(input);

    expect(handleChange).toHaveBeenCalled();
  });

  it('handles rapid typing', async () => {
    const user = userEvent.setup();
    const handleChange = vi.fn();
    render(<SearchInput value="" onChange={handleChange} />);

    const input = screen.getByPlaceholderText('Search GitHub users...');
    await user.type(input, 'github');

    expect(handleChange).toHaveBeenCalledTimes(6); // One for each character
  });
});