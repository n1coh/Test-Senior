import { describe, it, expect, vi } from 'vitest';
import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { ActionBar } from './ActionBar';

describe('ActionBar', () => {
  const defaultProps = {
    selectedCount: 0,
    totalCount: 10,
    allSelected: false,
    onSelectAll: vi.fn(),
    onDuplicate: vi.fn(),
    onDelete: vi.fn(),
    showCheckbox: true,
  };

  it('does not render when showCheckbox is false', () => {
    const { container } = render(<ActionBar {...defaultProps} showCheckbox={false} />);
    expect(container.firstChild).toBeNull();
  });

  it('does not render when totalCount is 0', () => {
    const { container } = render(<ActionBar {...defaultProps} totalCount={0} />);
    expect(container.firstChild).toBeNull();
  });

  it('renders select all checkbox', () => {
    render(<ActionBar {...defaultProps} />);
    const checkbox = screen.getByRole('checkbox');
    expect(checkbox).toBeInTheDocument();
  });

  it('displays correct count', () => {
    render(<ActionBar {...defaultProps} selectedCount={3} totalCount={10} />);
    expect(screen.getByText(/select all \(3\/10\)/i)).toBeInTheDocument();
  });

  it('select all checkbox is unchecked when not all selected', () => {
    render(<ActionBar {...defaultProps} selectedCount={3} allSelected={false} />);
    const checkbox = screen.getByRole('checkbox') as HTMLInputElement;
    expect(checkbox.checked).toBe(false);
  });

  it('select all checkbox is checked when all selected', () => {
    render(<ActionBar {...defaultProps} selectedCount={10} allSelected={true} />);
    const checkbox = screen.getByRole('checkbox') as HTMLInputElement;
    expect(checkbox.checked).toBe(true);
  });

  it('calls onSelectAll when checkbox is clicked', async () => {
    const user = userEvent.setup();
    const handleSelectAll = vi.fn();
    render(<ActionBar {...defaultProps} onSelectAll={handleSelectAll} />);

    const checkbox = screen.getByRole('checkbox');
    await user.click(checkbox);

    expect(handleSelectAll).toHaveBeenCalledTimes(1);
  });

  it('shows action buttons when items are selected', () => {
    render(<ActionBar {...defaultProps} selectedCount={3} />);
    expect(screen.getByText(/duplicate \(3\)/i)).toBeInTheDocument();
    expect(screen.getByText(/delete \(3\)/i)).toBeInTheDocument();
  });

  it('hides action buttons when no items are selected', () => {
    render(<ActionBar {...defaultProps} selectedCount={0} />);
    expect(screen.queryByText(/duplicate/i)).not.toBeInTheDocument();
    expect(screen.queryByText(/delete/i)).not.toBeInTheDocument();
  });

  it('calls onDuplicate when duplicate button is clicked', async () => {
    const user = userEvent.setup();
    const handleDuplicate = vi.fn();
    render(<ActionBar {...defaultProps} selectedCount={2} onDuplicate={handleDuplicate} />);

    const duplicateButton = screen.getByText(/duplicate \(2\)/i);
    await user.click(duplicateButton);

    expect(handleDuplicate).toHaveBeenCalledTimes(1);
  });

  it('calls onDelete when delete button is clicked', async () => {
    const user = userEvent.setup();
    const handleDelete = vi.fn();
    render(<ActionBar {...defaultProps} selectedCount={2} onDelete={handleDelete} />);

    const deleteButton = screen.getByText(/delete \(2\)/i);
    await user.click(deleteButton);

    expect(handleDelete).toHaveBeenCalledTimes(1);
  });

  it('shows correct selected count in action buttons', () => {
    render(<ActionBar {...defaultProps} selectedCount={5} />);
    expect(screen.getByText(/duplicate \(5\)/i)).toBeInTheDocument();
    expect(screen.getByText(/delete \(5\)/i)).toBeInTheDocument();
  });

  it('duplicate button has correct aria-label', () => {
    render(<ActionBar {...defaultProps} selectedCount={3} />);
    const duplicateButton = screen.getByLabelText('Duplicate 3 selected items');
    expect(duplicateButton).toBeInTheDocument();
  });

  it('delete button has correct aria-label', () => {
    render(<ActionBar {...defaultProps} selectedCount={3} />);
    const deleteButton = screen.getByLabelText('Delete 3 selected items');
    expect(deleteButton).toBeInTheDocument();
  });

  it('handles single item selection', () => {
    render(<ActionBar {...defaultProps} selectedCount={1} />);
    expect(screen.getByText(/select all \(1\/10\)/i)).toBeInTheDocument();
    expect(screen.getByText(/duplicate \(1\)/i)).toBeInTheDocument();
    expect(screen.getByText(/delete \(1\)/i)).toBeInTheDocument();
  });

  it('handles all items selected', () => {
    render(<ActionBar {...defaultProps} selectedCount={10} totalCount={10} allSelected={true} />);
    expect(screen.getByText(/select all \(10\/10\)/i)).toBeInTheDocument();
  });
});