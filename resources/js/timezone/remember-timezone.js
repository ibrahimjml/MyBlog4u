export const rememberTimezone = ({ timezone }) => {
  document.cookie = `user_timezone=${encodeURIComponent(timezone)};path=/;max-age=31536000;SameSite=Lax`;
};
