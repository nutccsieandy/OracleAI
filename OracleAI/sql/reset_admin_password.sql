UPDATE users
SET password = '$2y$12$jcSqn4XnNLbLh5QylIt5H.lVCNW8njBDcD.9E4PlACOMO4Z5i1FLm',
    role = 'admin',
    status = 'active'
WHERE email = 'admin@example.com';
