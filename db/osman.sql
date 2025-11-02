-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 02/11/2025 às 15:07
-- Versão do servidor: 10.11.13-MariaDB-0ubuntu0.24.04.1
-- Versão do PHP: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `osman`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Development', '2025-10-23 21:21:17', '2025-10-23 21:21:17'),
(2, 'Desenvolvimento de Software', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(3, 'Inteligência Artificial', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(4, 'Ciência de Dados', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(5, 'Segurança da Informação', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(6, 'Blockchain', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(7, 'Robótica', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(8, 'Programação Web', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(9, 'Design UX/UI', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(10, 'Cloud Computing', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(11, 'Realidade Virtual e Aumentada', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(12, 'Educação Online', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(13, 'Bootcamp', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(14, 'Workshop Técnico', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(15, 'Startups', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(16, 'Marketing Digital', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(17, 'Gestão de Projetos', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(18, 'Finanças e Investimentos', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(19, 'Liderança e Inovação', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(20, 'E-commerce', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(21, 'Empreendedorismo Feminino', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(22, 'Vendas e Negociação', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(23, 'Networking Empresarial', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(24, 'Música', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(25, 'Cinema', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(26, 'Teatro', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(27, 'Fotografia', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(28, 'Artes Visuais', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(29, 'Dança', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(30, 'Literatura', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(31, 'Moda', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(32, 'Cultura Local', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(33, 'Exposição de Arte', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(34, 'Futebol', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(35, 'Basquete', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(36, 'Corrida', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(37, 'Ciclismo', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(38, 'Yoga e Meditação', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(39, 'Fitness', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(40, 'Artes Marciais', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(41, 'Esportes Aquáticos', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(42, 'Treinamento Funcional', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(43, 'Meio Ambiente', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(44, 'Voluntariado', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(45, 'Direitos Humanos', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(46, 'Sustentabilidade', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(47, 'Igualdade de Gênero', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(48, 'Ações Comunitárias', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(49, 'Autoconhecimento', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(50, 'Psicologia', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(51, 'Saúde Mental', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(52, 'Coaching', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(53, 'Motivação', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(54, 'Comunicação Pessoal', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(55, 'Produtividade', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(56, 'Shows e Festivais', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(57, 'Gastronomia', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(58, 'Games e eSports', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(59, 'Eventos Infantis', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(60, 'Feiras e Exposições', '2025-10-24 21:01:33', '2025-10-24 21:01:33'),
(61, 'Turismo e Viagens', '2025-10-24 21:01:33', '2025-10-24 21:01:33');

-- --------------------------------------------------------

--
-- Estrutura para tabela `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `image` varchar(300) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `birth_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Índices de tabela `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT de tabela `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `events_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
