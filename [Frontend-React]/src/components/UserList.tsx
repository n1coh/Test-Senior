import type { GitHubUser } from '../types/github';
import { UserCard } from './UserCard';
import './UserList.css';

interface UserListProps {
  users: GitHubUser[];
  selectedIds: Set<number>;
  onSelectUser: (userId: number) => void;
  showCheckbox: boolean;
}

export function UserList({ users, selectedIds, onSelectUser, showCheckbox }: UserListProps) {
  if (users.length === 0) {
    return null;
  }

  return (
    <div className="user-list">
      {users.map((user) => (
        <UserCard
          key={`${user.id}-${user.login}`}
          user={user}
          isSelected={selectedIds.has(user.id)}
          onSelect={onSelectUser}
          showCheckbox={showCheckbox}
        />
      ))}
    </div>
  );
}