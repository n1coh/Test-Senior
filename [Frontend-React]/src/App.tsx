import { useState, useEffect } from 'react';
import type { GitHubUser } from './types/github';
import { searchUsers, GitHubApiError } from './services/githubApi';
import { useDebounce } from './hooks/useDebounce';
import { SearchInput } from './components/SearchInput';
import { ActionBar } from './components/ActionBar';
import { UserList } from './components/UserList';
import './App.css';

function App() {
  const [query, setQuery] = useState('');
  const [users, setUsers] = useState<GitHubUser[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [isRateLimit, setIsRateLimit] = useState(false);
  const [selectedIds, setSelectedIds] = useState<Set<number>>(new Set());
  const [editMode, setEditMode] = useState(false);

  const debouncedQuery = useDebounce(query, 300);

  // Search effect
  useEffect(() => {
    const performSearch = async () => {
      if (!debouncedQuery.trim()) {
        setUsers([]);
        setError(null);
        setIsRateLimit(false);
        setSelectedIds(new Set());
        return;
      }

      setLoading(true);
      setError(null);
      setIsRateLimit(false);
      setSelectedIds(new Set());

      try {
        const data = await searchUsers(debouncedQuery);
        setUsers(data.items);
      } catch (err) {
        if (err instanceof GitHubApiError) {
          setError(err.message);
          setIsRateLimit(err.isRateLimit);
        } else {
          setError('An unexpected error occurred');
        }
        setUsers([]);
      } finally {
        setLoading(false);
      }
    };

    performSearch();
  }, [debouncedQuery]);

  const handleSelectUser = (userId: number) => {
    setSelectedIds((prev) => {
      const newSet = new Set(prev);
      if (newSet.has(userId)) {
        newSet.delete(userId);
      } else {
        newSet.add(userId);
      }
      return newSet;
    });
  };

  const handleSelectAll = () => {
    if (selectedIds.size === users.length) {
      setSelectedIds(new Set());
    } else {
      setSelectedIds(new Set(users.map((u) => u.id)));
    }
  };

  const handleDuplicate = () => {
    const selectedUsers = users.filter((u) => selectedIds.has(u.id));
    const duplicates = selectedUsers.map((user) => ({
      ...user,
      id: Date.now() + Math.random(), // Generate unique ID for duplicates
    }));
    setUsers([...users, ...duplicates]);
    setSelectedIds(new Set());
  };

  const handleDelete = () => {
    setUsers(users.filter((u) => !selectedIds.has(u.id)));
    setSelectedIds(new Set());
  };

  const toggleEditMode = () => {
    setEditMode(!editMode);
    setSelectedIds(new Set());
  };

  return (
    <div className="app">
      <header className="app-header">
        <h1 className="app-title">GitHub User Search</h1>
        <button
          onClick={toggleEditMode}
          className={`edit-mode-toggle ${editMode ? 'active' : ''}`}
          aria-pressed={editMode}
        >
          {editMode ? 'Exit Edit Mode' : 'Edit Mode'}
        </button>
      </header>

      <main className="app-main">
        <SearchInput
          value={query}
          onChange={setQuery}
          disabled={isRateLimit}
        />

        {loading && <div className="loading">Searching...</div>}

        {error && (
          <div className={`error ${isRateLimit ? 'rate-limit' : ''}`}>
            {error}
          </div>
        )}

        {!loading && !error && query && users.length === 0 && (
          <div className="no-results">
            No users found for "{query}"
          </div>
        )}

        {users.length > 0 && (
          <>
            <ActionBar
              selectedCount={selectedIds.size}
              totalCount={users.length}
              allSelected={selectedIds.size === users.length}
              onSelectAll={handleSelectAll}
              onDuplicate={handleDuplicate}
              onDelete={handleDelete}
              showCheckbox={editMode}
            />
            <UserList
              users={users}
              selectedIds={selectedIds}
              onSelectUser={handleSelectUser}
              showCheckbox={editMode}
            />
          </>
        )}
      </main>
    </div>
  );
}

export default App;