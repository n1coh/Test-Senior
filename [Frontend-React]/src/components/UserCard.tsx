import type { GitHubUser } from '../types/github';
import './UserCard.css';

interface UserCardProps {
  user: GitHubUser;
  isSelected: boolean;
  onSelect: (userId: number) => void;
  showCheckbox: boolean;
}

export function UserCard({ user, isSelected, onSelect, showCheckbox }: UserCardProps) {
  const handleCheckboxChange = () => {
    onSelect(user.id);
  };

  return (
    <div className={`user-card ${isSelected ? 'selected' : ''}`}>
      {showCheckbox && (
        <div className="checkbox-container">
          <input
            type="checkbox"
            checked={isSelected}
            onChange={handleCheckboxChange}
            className="user-checkbox"
            aria-label={`Select ${user.login}`}
          />
        </div>
      )}
      <div className="user-card-content">
        <img
          src={user.avatar_url}
          alt={`${user.login} avatar`}
          className="user-avatar"
          loading="lazy"
        />
        <div className="user-info">
          <h3 className="user-login">{user.login}</h3>
          <span className="user-type">{user.type}</span>
        </div>
        <a
          href={user.html_url}
          target="_blank"
          rel="noopener noreferrer"
          className="user-link"
          onClick={(e) => e.stopPropagation()}
        >
          View Profile
        </a>
      </div>
    </div>
  );
}