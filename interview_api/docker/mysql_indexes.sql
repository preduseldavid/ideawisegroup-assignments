-- Additional indexes for large datasets
ALTER TABLE `test_users`
  ADD INDEX `idx_test_users_user_type` (`user_type`),
  ADD INDEX `idx_test_users_last_login_at` (`last_login_at`),
  ADD INDEX `idx_test_users_is_member` (`is_member`),
  ADD INDEX `idx_test_users_is_active_user_type` (`is_active`,`user_type`),
  ADD INDEX `idx_test_users_is_member_last_login_at` (`is_member`,`last_login_at`);


