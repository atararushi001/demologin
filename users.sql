
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`, `updated_at`) VALUES
(4, 'admin', '$2y$10$amjyzvQ0NryRByQPmVElg.1n4oRehanlwaeRN/EWFnpwS6nkxphMC', NULL, '2025-07-30 09:34:15', '2025-07-30 09:34:15'),
(5, 'admin1@gmail.com', '$2y$10$UbfxT72ccultCKayC5xQJuRR5.yq.maABa8OY/Naj5DWwLmhJ2xcO', NULL, '2025-08-06 05:36:04', '2025-08-06 05:36:04'),
(6, 'sasdas@gmail.com', '$2y$10$6ZlpdvBmW5mEiHdiTjtKzua4MSQOUE0fsaRZtsxIS0kRMHQbQPELe', NULL, '2025-08-06 09:00:16', '2025-08-06 09:00:16');


ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;


CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--