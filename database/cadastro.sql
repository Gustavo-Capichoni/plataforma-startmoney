-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 24/07/2025 às 14:44
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Charset settings
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dadoss: `cadastro`
--

-- --------------------------------------------------------
-- Estrutura para tabela `usuarios`
-- --------------------------------------------------------
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `saldo` decimal(15,8) DEFAULT 0.00000000,
  `data_cadastro` timestamp NULL DEFAULT current_timestamp(),
  `telefone` varchar(20) NOT NULL,
  `nivel` varchar(45) NOT NULL DEFAULT 'Traders Novatos',
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuarioscol_UNIQUE` (`email`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dados para a tabela `usuarios`
--
INSERT INTO `usuarios` (`id`, `email`, `senha`, `saldo`, `data_cadastro`, `telefone`, `nivel`) VALUES
(26, 'hgaalipop360@gmail.com', '$2y$10$nbvU932.MNuXju6teRwER.ZDGz4g8MljHNUxGdLIEqbMnSVw4KhMS', 6672.31000000, '2025-06-25 22:32:14', '22983487406', 'Traders Novatos'),
(27, 'hgf0@gmail.com', '$2y$10$7fGFwWaSZ/ev30DNTWWqA.Tkkzg.CT/6Lgx6EZZ281u3X.gCzoqGe', 10.00000000, '2025-06-27 01:10:19', '21983412345', 'Traders Senior'),
(28, 'jo@gmail.com', '$2y$10$fzs/pAb3DxuqO/WoN7goHOmsk1qjfrV.wjvHp/NvxFabBbLciZvu6', 0.00000000, '2025-06-28 01:03:35', '21996442455', 'Traders Senior'),
(29, 'wq60@gmail.com', '$2y$10$7J/ss.GATTQgtXq4adAp6eNldnmd9pcUSvlZOMYTyB5LsK4ahUQKW', 10.00000000, '2025-06-28 23:48:30', '21983888406', 'Traders Novatos'),
(30, 'guet360@gmail.com', '$2y$10$mhNnL80FOYFcS1PoTWBAB.SvN0KYLFxovwD/WGfMTJMft.u8W77pa', 9.00000000, '2025-06-29 00:54:37', '21983489897', 'Traders Expert'),
(31, 'kalipop360@gmail.com', '$2y$10$OHJoe/SrcpN8976UmpwF0uiJ1YMEfEZj2ZUhdiNuJn6xb0842Vcfa', 95539.05386000, '2025-06-29 17:49:04', '21983487406', 'Traders Elite'),
(32, 'joa@gmail.com', '$2y$10$oyb9cLx4IEVkHFp3P/OKL.sI3js7cG/5Sc14424yR1yLGtzjWh6Li', 10.00000000, '2025-06-30 16:11:01', '21996453764', 'Traders Novatos'),
(33, 'ud60@gmail.com', '$2y$10$TE4FCKnmYH.YBiPT9Tm7YeShAGmESBll4TfEByil09aG8AEDA2ygC', 13.39800000, '2025-06-30 16:23:47', '21983488888', 'Traders Novatos'),
(34, 'jon0@gmail.com', '$2y$10$yya0EIlVIo9RLe6mvSu70.DRPxvPZo/NU1TAM0IQPvQHCAuBP0qRC', 14.12100000, '2025-06-30 19:11:17', '2198300000', 'Traders Novatos'),
(35, 'marciodejesusvizeu@gmail.com', '$2y$10$9MQgm6Qf1jHBaqQBEZj2XemPZ0zLt4OlgG6ekcJVzQ1qMrLO3dXWS', 230.00000000, '2025-07-01 16:12:15', '21979301377', 'Traders Senior'),
(36, 'kau0@gmail.com', '$2y$10$y5.5N8IwgkG3sKveEFUIYuy5hLLTMxwTwCqPAV32VJeU4HiNeVf.u', 10.00000000, '2025-07-03 20:24:46', '21888487406', 'Traders Novatos'),
(37, 'op360@gmail.com', '$2y$10$7TG/c3MJrPhtRokoz5dr/.tGUOK80F4UY1qKZHWJpJfGvuQhiyMkq', 10.00000000, '2025-07-17 12:17:46', '21983888806', 'Traders Junior'),
(38, 'j0@gmail.com', '$2y$10$zCYKs/JNGk06ahoCah6M2.sgw9oVkBIn/Z/TihOSrWU1CUZAyW3sy', 10.00000000, '2025-07-17 13:29:22', '21983499996', 'Traders Junior'),
(39, 'juni60@gmail.com', '$2y$10$xVL2Z75ntAsFKUXUC6l2H.Nia6os/rRRdq8yST.ZVtRC7m/MWTE5e', 10.00000000, '2025-07-17 14:19:49', '29999487406', 'Traders Senior'),
(40, 'hf3854098@gmail.com', '$2y$10$PTXyTuSl31PlncVmkpgpVe1Y.Vp3YfmeRuqRZDaCSZeJCkOwknH0e', 0.72000000, '2025-07-19 03:06:18', '21998147926', 'Traders Novatos'),
(41, 'fff@gmail.com', '$2y$10$x5Wikmf82EzyBFJ9O9ogK.PFNnlg6iFXSdLAAEaGvH/dKWIO0fjiq', 10.00000000, '2025-07-20 18:26:46', '88883487406', 'Traders Novatos'),
(42, 'priscilaerbe@hotmail.com', '$2y$10$m6qPfoZuACoVQKPXeKqAh.gtn/RXOZzxkrNLUFZ/IlwWJxS8jC8Du', 10.00000000, '2025-07-21 14:47:24', '21986285476', 'Traders Novatos'),
(43, 'hugo8@gmail.com', '$2y$10$hzMXZzO4JOaKeCKjh7PoD.g601OSgIu8krTJpvhh29pBseniK3WwS', 10.00000000, '2025-07-21 14:54:05', '219982555', 'Traders Novatos');

-- --------------------------------------------------------
-- Estrutura para tabela `depositos`
-- --------------------------------------------------------
CREATE TABLE `depositos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `valor` decimal(16,8) NOT NULL,
  `data_deposito` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'pendente',
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `depositos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dados para tabela `depositos`
INSERT INTO `depositos` (`id`, `usuario_id`, `valor`, `data_deposito`, `status`) VALUES
(18, 26, 23.00000000, '2025-07-21 15:52:46', 'pendente'),
(19, 39, 10.00000000, '2025-07-21 20:14:38', 'pendente'),
(20, 41, 10.00000000, '2025-07-21 20:24:23', 'pendente'),
(21, 41, 32.00000000, '2025-07-21 20:36:53', 'pendente'),
(22, 41, 10.00000000, '2025-07-22 14:45:17', 'pendente'),
(23, 41, 10.00000000, '2025-07-22 14:48:37', 'pendente'),
(24, 26, 10.00000000, '2025-07-24 12:36:03', 'pendente');

-- --------------------------------------------------------
-- Estrutura para tabela `subscricoes`
-- --------------------------------------------------------
CREATE TABLE `subscricoes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `trader_id` varchar(20) NOT NULL,
  `valor_copiado` decimal(12,2) NOT NULL,
  `pnl_original` decimal(12,2) NOT NULL,
  `data_subscricao` timestamp NOT NULL DEFAULT current_timestamp(),
  `encerrada` tinyint(1) DEFAULT 0,
  `valor_final` decimal(10,2) DEFAULT NULL,
  `pnl_final` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `subscricoes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Dados para tabela `subscricoes`
INSERT INTO `subscricoes` (`id`, `usuario_id`, `trader_id`, `valor_copiado`, `pnl_original`, `data_subscricao`, `encerrada`, `valor_final`, `pnl_final`) VALUES
(91, 26, '0xxx306', 50.00, 28000.00, '2025-07-03 15:19:27', 1, 52.02, 29131.00),
(92, 26, '0xxx304', 20.00, 15000.00, '2025-07-03 15:19:42', 1, 20.00, 15.00),
(93, 26, '0xxx522', 20.00, 32492.10, '2025-07-03 15:24:34', 1, 20.00, 32492.00),
(94, 26, '0xxx523', 6600.00, 12540.00, '2025-07-03 15:29:00', 1, 6600.00, 12540.00),
(95, 26, '0xxx361', 1000.00, 48228.00, '2025-07-03 15:34:29', 1, 1000.00, 48228.00),
(96, 26, '0xxx302', 20.00, 25000.00, '2025-07-03 16:49:51', 1, 20.81, 26010.00),
(97, 26, '0xxx226', 20.00, 18000.00, '2025-07-03 16:53:16', 1, 20.00, 18.00),
(98, 26, '0xxx523', 20.00, 12540.00, '2025-07-03 16:58:21', 1, 22.08, 13845.00),
(99, 26, '0xxx691', 20.00, 11852.50, '2025-07-03 16:58:33', 1, 22.08, 13086.00),
(100, 26, '0xxx302', 20.00, 25000.00, '2025-07-03 16:58:39', 1, 20.00, 25.00),
(101, 26, '0xxx531', 20.00, 22510.00, '2025-07-03 17:10:52', 1, 20.00, 22.00),
(102, 26, '0xxx175', 20.00, 10000.00, '2025-07-03 17:11:17', 1, 22.08, 11040.00),
(103, 26, '0xxx531', 20.00, 22510.00, '2025-07-03 17:15:10', 1, 21.66, 24.00),
(104, 31, '0xxx258', 20.00, 7000.00, '2025-07-03 18:07:15', 1, 21.05, 7.00),
(105, 31, '0xxx529', 20.00, 38920.80, '2025-07-04 13:58:56', 1, 20.21, 39.00),
(106, 31, '0xxx304', 20.00, 15000.00, '2025-07-04 14:47:08', 1, 20.40, 15.00),
(107, 31, '0xxx258', 2000.00, 7000.00, '2025-07-04 14:47:22', 1, 95.99, 335.00),
(108, 31, '0xxx175', 50000.00, 10000.00, '2025-07-04 14:47:39', 1, 2.40, 479.00),
(109, 31, '0xxx361', 20.00, 48228.00, '2025-07-04 15:47:21', 1, 810.92, 1.00),
(110, 31, '0xxx301', 20.00, 35000.00, '2025-07-12 18:17:41', 1, 20.02, 35.00),
(111, 31, '0xxx314', 39.00, 19400.00, '2025-07-12 18:17:56', 1, 39.00, 19.00),
(112, 31, '0xxx525', 20.00, 8726.30, '2025-07-13 18:54:41', 1, 73.95, 32.00),
(113, 31, '0xxx525', 20.00, 8726.30, '2025-07-13 18:54:51', 1, 20.00, 8.00),
(114, 35, '0xxx361', 20.00, 48228.00, '2025-07-20 16:13:59', 0, NULL, NULL);

-- --------------------------------------------------------
-- Estrutura para tabela `saques`
-- --------------------------------------------------------
CREATE TABLE `saques` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `valor` decimal(16,8) NOT NULL,
  `metodo` varchar(50) NOT NULL,
  `carteira` varchar(255) DEFAULT NULL,
  `data_solicitacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'pendente',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dados para tabela `saques`
INSERT INTO `saques` (`id`, `usuario_id`, `valor`, `metodo`, `carteira`, `data_solicitacao`, `status`) VALUES
(1, 26, 10.00000000, 'cripto', 'TBgZxyGC3uuimbAEqcxf12hFGXTBYoYxZL', '2025-07-21 15:21:06', 'pendente'),
(2, 41, 10.00000000, 'cripto', 'TBgZxyGC3uuimbAEqcxf12hFGXTBYoYxZL', '2025-07-21 20:21:33', 'pendente');

-- --------------------------------------------------------
-- Estrutura para tabela `historico_trades`
-- --------------------------------------------------------
CREATE TABLE `historico_trades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `trader_id` varchar(20) NOT NULL,
  `operacao` varchar(10) NOT NULL,
  `ativo` varchar(20) NOT NULL,
  `entrada` decimal(15,8) NOT NULL,
  `saida` decimal(15,8) DEFAULT NULL,
  `quantidade` decimal(16,8) NOT NULL,
  `data_operacao` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `historico_trades_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Estrutura para tabela `suporte`
-- --------------------------------------------------------
CREATE TABLE `suporte` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `mensagem` text NOT NULL,
  `resposta` text DEFAULT NULL,
  `data_suporte` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'pendente',
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `suporte_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
