import './ActionBar.css';

interface ActionBarProps {
  selectedCount: number;
  totalCount: number;
  allSelected: boolean;
  onSelectAll: () => void;
  onDuplicate: () => void;
  onDelete: () => void;
  showCheckbox: boolean;
}

export function ActionBar({
  selectedCount,
  totalCount,
  allSelected,
  onSelectAll,
  onDuplicate,
  onDelete,
  showCheckbox,
}: ActionBarProps) {
  if (!showCheckbox || totalCount === 0) {
    return null;
  }

  return (
    <div className="action-bar">
      <div className="select-all-container">
        <label className="select-all-label">
          <input
            type="checkbox"
            checked={allSelected}
            onChange={onSelectAll}
            className="select-all-checkbox"
          />
          <span>
            Select all ({selectedCount}/{totalCount})
          </span>
        </label>
      </div>

      {selectedCount > 0 && (
        <div className="action-buttons">
          <button
            onClick={onDuplicate}
            className="action-button duplicate-button"
            aria-label={`Duplicate ${selectedCount} selected items`}
          >
            Duplicate ({selectedCount})
          </button>
          <button
            onClick={onDelete}
            className="action-button delete-button"
            aria-label={`Delete ${selectedCount} selected items`}
          >
            Delete ({selectedCount})
          </button>
        </div>
      )}
    </div>
  );
}