CREATE DATABASE IF NOT EXISTS `sistema_academia` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sistema_academia`;

DROP TABLE IF EXISTS `alunos`;
CREATE TABLE `alunos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `modalidade` varchar(50) NOT NULL,
  `plano` varchar(50) NOT NULL,
  `objetivo` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `alunos` (`id`, `nome`, `telefone`, `modalidade`, `plano`, `objetivo`) VALUES
(1, 'Jason Duval', '(21) 98888-7777', 'Musculação', 'Trimestral', 'Hipertrofia e condicionamento');

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(100) NOT NULL,
  `tipo` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`) VALUES
(1, 'Lúcia Caminos', 'admin@vicefit.com', 'vice2026', 'admin'),
(2, 'Jason Duval', 'aluno@vicefit.com', '123456', 'aluno');
