-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 23-Mar-2026 às 11:35
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `mydb`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `avaliacoes`
--

CREATE TABLE `avaliacoes` (
  `id` int(11) NOT NULL,
  `matricula_id` int(11) NOT NULL,
  `nota_final` decimal(4,1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `avaliacoes`
--

INSERT INTO `avaliacoes` (`id`, `matricula_id`, `nota_final`) VALUES
(1, 1, 15.0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `cursos`
--

CREATE TABLE `cursos` (
  `Id_cursos` int(11) NOT NULL,
  `Nome` varchar(255) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `cursos`
--

INSERT INTO `cursos` (`Id_cursos`, `Nome`, `ativo`) VALUES
(1, 'desenvolvimento web', 1),
(2, 'gestão', 1),
(3, 'ciencias', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `disciplinas`
--

CREATE TABLE `disciplinas` (
  `Id_disciplina` int(11) NOT NULL,
  `nome_disciplina` varchar(255) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `disciplinas`
--

INSERT INTO `disciplinas` (`Id_disciplina`, `nome_disciplina`, `ativo`) VALUES
(1, 'gestao', 1),
(2, 'matematica', 1),
(3, 'portugues', 1),
(4, 'estudo do meio', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `fichas_aluno`
--

CREATE TABLE `fichas_aluno` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telemovel` varchar(50) DEFAULT NULL,
  `morada` text DEFAULT NULL,
  `curso_id` int(11) NOT NULL,
  `foto_path` varchar(255) DEFAULT NULL,
  `estado` enum('Rascunho','Submetida','Aprovada','Rejeitada') NOT NULL DEFAULT 'Rascunho',
  `data_submissao` datetime DEFAULT NULL,
  `observacoes_gestor` text DEFAULT NULL,
  `gestor_id` int(11) DEFAULT NULL,
  `data_validacao` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `fichas_aluno`
--

INSERT INTO `fichas_aluno` (`id`, `user_id`, `nome`, `email`, `telemovel`, `morada`, `curso_id`, `foto_path`, `estado`, `data_submissao`, `observacoes_gestor`, `gestor_id`, `data_validacao`) VALUES
(1, 1, 'maia teixeira', 'maia12345@gmail.com', '947219874', 'rua da rua 7', 3, NULL, 'Aprovada', '2026-03-20 15:10:56', 'aprovado', 3, '2026-03-20 15:11:09');

-- --------------------------------------------------------

--
-- Estrutura da tabela `matriculas`
--

CREATE TABLE `matriculas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `ficha_id` int(11) NOT NULL,
  `estado` enum('Pendente','Aprovado','Rejeitado') NOT NULL DEFAULT 'Pendente',
  `data_pedido` datetime NOT NULL DEFAULT current_timestamp(),
  `funcionario_id` int(11) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `data_decisao` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `matriculas`
--

INSERT INTO `matriculas` (`id`, `user_id`, `curso_id`, `ficha_id`, `estado`, `data_pedido`, `funcionario_id`, `observacoes`, `data_decisao`) VALUES
(1, 1, 3, 1, 'Aprovado', '2026-03-20 15:11:35', 2, 'aceite', '2026-03-20 15:11:52');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pautas`
--

CREATE TABLE `pautas` (
  `id` int(11) NOT NULL,
  `disciplina_id` int(11) NOT NULL,
  `ano_letivo` int(11) NOT NULL,
  `epoca` enum('Normal','Recurso','Especial') NOT NULL,
  `funcionario_id` int(11) NOT NULL,
  `data_criacao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `pautas`
--

INSERT INTO `pautas` (`id`, `disciplina_id`, `ano_letivo`, `epoca`, `funcionario_id`, `data_criacao`) VALUES
(1, 3, 2026, 'Normal', 2, '2026-03-20 14:48:44'),
(2, 4, 2026, 'Especial', 2, '2026-03-20 15:12:12');

-- --------------------------------------------------------

--
-- Estrutura da tabela `plano_estudos`
--

CREATE TABLE `plano_estudos` (
  `cursos` int(11) NOT NULL,
  `disciplinas` int(11) NOT NULL,
  `ano` int(11) DEFAULT NULL,
  `semestre` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `plano_estudos`
--

INSERT INTO `plano_estudos` (`cursos`, `disciplinas`, `ano`, `semestre`) VALUES
(1, 3, 2, 2),
(2, 2, 2, 2),
(2, 3, 2, 1),
(3, 4, 3, 3);

-- --------------------------------------------------------

--
-- Estrutura da tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `perfil` enum('Aluno','Funcionário','Gestor') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `perfil`, `created_at`) VALUES
(1, 'maia', '$2y$10$rt5QYGX673KLw/FBr1lKg.EEMSvTiZrCUzycHkG8c5zo969PDgQmm', 'Aluno', '2026-03-20 14:36:29'),
(2, 'fernando', '$2y$10$KYzRQoSCxs29R2ivNKuvlu3KvM3oz26M/.fX2ZJ2xNeLCQkEldVvq', 'Funcionário', '2026-03-20 14:37:09'),
(3, 'ruben', '$2y$10$ky7I3pdpuTJGGx6bhO5PjOJcVOL8fiPy597lEEmJyFL6ZVlXj7jG2', 'Gestor', '2026-03-20 14:37:33'),
(4, 'miguel', '$2y$10$ONTMiLVMEKINUi.RUD2ga.QQhMZHq2nAzZx9kzVw8JG1.XbXJViGG', 'Aluno', '2026-03-23 09:45:45'),
(5, 'manuel', '$2y$10$1K1XAm.CpUXB46jFXLkTOeo3BxG97Na5V8jjoQFMgaOU/vBXRxGB6', 'Funcionário', '2026-03-23 09:46:49'),
(6, 'joao', '$2y$10$LJkPnhX8YlPX9NEqoIhvtOUPrkn2ZX6RvTydNznihH2SQemY4q1ue', 'Gestor', '2026-03-23 09:47:44');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricula_id` (`matricula_id`);

--
-- Índices para tabela `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`Id_cursos`);

--
-- Índices para tabela `disciplinas`
--
ALTER TABLE `disciplinas`
  ADD PRIMARY KEY (`Id_disciplina`);

--
-- Índices para tabela `fichas_aluno`
--
ALTER TABLE `fichas_aluno`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `curso_id` (`curso_id`),
  ADD KEY `gestor_id` (`gestor_id`);

--
-- Índices para tabela `matriculas`
--
ALTER TABLE `matriculas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `curso_id` (`curso_id`),
  ADD KEY `ficha_id` (`ficha_id`),
  ADD KEY `funcionario_id` (`funcionario_id`);

--
-- Índices para tabela `pautas`
--
ALTER TABLE `pautas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `disciplina_id` (`disciplina_id`),
  ADD KEY `funcionario_id` (`funcionario_id`);

--
-- Índices para tabela `plano_estudos`
--
ALTER TABLE `plano_estudos`
  ADD PRIMARY KEY (`cursos`,`disciplinas`),
  ADD KEY `disciplinas` (`disciplinas`);

--
-- Índices para tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `cursos`
--
ALTER TABLE `cursos`
  MODIFY `Id_cursos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `disciplinas`
--
ALTER TABLE `disciplinas`
  MODIFY `Id_disciplina` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `fichas_aluno`
--
ALTER TABLE `fichas_aluno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `matriculas`
--
ALTER TABLE `matriculas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `pautas`
--
ALTER TABLE `pautas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD CONSTRAINT `avaliacoes_ibfk_1` FOREIGN KEY (`matricula_id`) REFERENCES `matriculas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `fichas_aluno`
--
ALTER TABLE `fichas_aluno`
  ADD CONSTRAINT `fichas_aluno_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fichas_aluno_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`Id_cursos`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fichas_aluno_ibfk_3` FOREIGN KEY (`gestor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Limitadores para a tabela `matriculas`
--
ALTER TABLE `matriculas`
  ADD CONSTRAINT `matriculas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `matriculas_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`Id_cursos`) ON UPDATE CASCADE,
  ADD CONSTRAINT `matriculas_ibfk_3` FOREIGN KEY (`ficha_id`) REFERENCES `fichas_aluno` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `matriculas_ibfk_4` FOREIGN KEY (`funcionario_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Limitadores para a tabela `pautas`
--
ALTER TABLE `pautas`
  ADD CONSTRAINT `pautas_ibfk_1` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas` (`Id_disciplina`) ON UPDATE CASCADE,
  ADD CONSTRAINT `pautas_ibfk_2` FOREIGN KEY (`funcionario_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `plano_estudos`
--
ALTER TABLE `plano_estudos`
  ADD CONSTRAINT `plano_estudos_ibfk_1` FOREIGN KEY (`cursos`) REFERENCES `cursos` (`Id_cursos`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `plano_estudos_ibfk_2` FOREIGN KEY (`disciplinas`) REFERENCES `disciplinas` (`Id_disciplina`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
