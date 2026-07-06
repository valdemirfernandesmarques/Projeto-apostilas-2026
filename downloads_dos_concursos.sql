-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 29/03/2026 às 21:59
-- Versão do servidor: 8.4.7
-- Versão do PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `downloads_dos_concursos`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `apostilas`
--

DROP TABLE IF EXISTS `apostilas`;
CREATE TABLE IF NOT EXISTS `apostilas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` text COLLATE utf8mb4_unicode_ci,
  `preco` decimal(10,2) NOT NULL,
  `estoque` int DEFAULT '0',
  `arquivo_pdf` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imagem` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `apostilas`
--

INSERT INTO `apostilas` (`id`, `titulo`, `descricao`, `preco`, `estoque`, `arquivo_pdf`, `imagem`, `ativo`, `data_criacao`) VALUES
(6, 'Título: Embrapa Autor: Inácio de Macedo Instituição: B.L. Ano: 2025 – 1ª Edição Nº de Páginas: 082 Tipo: Livro Digital Formato: .pdf Licença:', 'Este guia definitivo oferece um passo a passo para a aprovação no concurso da Embrapa. Com técnicas de estudo, estratégias para provas objetivas e discursivas, além de dicas para manter o foco e a disciplina, ele é essencial para quem deseja conquistar uma vaga.', 25.00, 0, 'pdf_69bd57b5c4322.pdf', '69bd57b5c408f.jpeg', 1, '2026-03-20 14:20:37'),
(7, 'Apostila Prefeitura de Florianópolis/SC 2026 - Assistente Administrativo', 'Características:\r\n\r\n- Material Digital;\r\n\r\n- Conteúdo completo, de acordo com o Edital 25/2026\r\n\r\n- Apostila elaborada por professores especializados em concursos.\r\n\r\n\r\nMatérias da Apostila:\r\n\r\nLíngua Portuguesa\r\nNoções de Informática\r\nRaciocínio Lógico\r\nConhecimentos Específicos\r\n\r\n+ BÔNUS:\r\n- Guia de Estudos\r\n- Questões Guiadas', 25.00, 0, 'pdf_69c1ef3bf1443.pdf', '69c1ef3bf121e.jpeg', 1, '2026-03-24 01:56:11'),
(8, 'Apostila Prefeitura de Florianópolis/SC 2026 - Assistente Administrativo', 'A Apostila Prefeitura Municipal de Florianópolis - SC 2026 - Assistente Administrativo foi organizada para proporcionar um melhor rendimento na sua preparação, abordando cada conteúdo de forma objetiva e direcionada. Estude para o Concurso da Prefeitura Municipal de Florianópolis - SC 2026 com um material de acordo com o Edital oficial para o cargo de Assistente Administrativo.\r\n\r\n\r\nCaracterísticas\r\n\r\n- Conteúdo de acordo com o edital oficial Nº 025 - 2025;\r\n\r\n- Material produzido por equipe especializada em concursos públicos;\r\n\r\n- Você receberá um bônus especial: Curso Online de disciplinas básicas (Língua Portuguesa e Informática).\r\n\r\n\r\nObs.: Este material não se limita à bibliografia oficial do edital. Os temas são abordados conforme o referencial adotado pelos autores, visando à clareza e à amplitude na preparação.\r\n\r\n\r\n\r\nMatérias da Apostila:\r\n\r\nLíngua Portuguesa\r\nNoções de Informática\r\nRaciocínio Lógico\r\nConhecimentos Específicos', 25.00, 7, 'pdf_69c528814f274.pdf', '69c528814b2df.jpeg', 1, '2026-03-26 12:37:21'),
(9, 'Instituição  Polícia Civil de Santa Catarina - PC-SC Cargo(s)  Escrivão de Polícia Civil Estado  SC Nível  Nível Superior Edição  Oficial', 'Conquiste sua vaga com a apostila Polícia Civil de Santa Catarina - PC-SC! A Nova Concursos está com você nessa jornada!\r\n\r\n\r\n\r\nNossa apostila foi elaborada combinando a experiência de professores especialistas em concursos públicos com a organização do nosso time editorial, oferecendo um conteúdo de alta qualidade.\r\n\r\n\r\n\r\nPor que escolher nossa apostila?\r\n\r\n\r\n\r\nTeoria focada e atualizada: conteúdo teórico de acordo com o Edital nº 02 - 2025, revisadas por nossa equipe até a data da publicação deste material;\r\n\r\n\r\n\r\nSeção “Hora de Praticar”: ao final de cada disciplina você encontrará questões gabaritadas recentes da Banca Idecan;\r\n\r\n\r\n\r\nDicas Exclusivas: fluxogramas, mnemônicos, box com dicas práticas, macetes e conceitos fundamentais, focados no que realmente cai na prova;\r\n\r\n\r\n\r\nEstudo Flexível: estude de qualquer lugar, seja com material impresso ou digital, tendo todo o conteúdo sempre à mão;\r\n\r\n\r\n\r\nAnotações Personalizadas: faça anotações, grifos e destaques diretamente na apostila, personalizando seu estudo de acordo as suas necessidades.\r\n\r\n\r\n\r\nInvista em sua preparação e aumente suas chances de alcançar a sua aprovação com a apostila Polícia Civil de Santa Catarina - PC-SC - Escrivão de Polícia Civil.\r\n\r\n\r\n\r\nConteúdo:\r\n\r\nNoções de Direito Processual Penal\r\n\r\nNoções de Direitos Humanos\r\n\r\nLegislação Institucional\r\n\r\nNoções De Administração\r\n\r\nLíngua Portuguesa\r\n\r\nRaciocínio Lógico-Matemático\r\n\r\n\r\n\r\nConteúdo On-line disponível em PDF para download:\r\n\r\nNoções De Direito Penal\r\n\r\nNoções de Direito Constitucional\r\n\r\nNoções de Direito Administrativo\r\n\r\nTecnologia da Informação, Segurança Cibernética e Crimes Digitais\r\n\r\nNoções de Contabilidade\r\n\r\n\r\n\r\nInformações Sobre o concurso Polícia Civil de Santa Catarina - PC-SC - Escrivão de Polícia Civil:\r\n\r\nVagas: 100 Vagas\r\n\r\nInscrições: De 15/12/2025 a 30/12/2025\r\n\r\nSalário: R$ 9.720,00\r\n\r\nTaxa de Inscrição: R$ 210,00\r\n\r\nProvas: 22/03/2026', 26.50, 15, 'pdf_69c6cd3b8d13f.pdf', '69c6cd3b8ccd7.jpeg', 1, '2026-03-27 18:32:27');

-- --------------------------------------------------------

--
-- Estrutura para tabela `downloads`
--

DROP TABLE IF EXISTS `downloads`;
CREATE TABLE IF NOT EXISTS `downloads` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int DEFAULT NULL,
  `apostila_id` int DEFAULT NULL,
  `pedido_id` int DEFAULT NULL,
  `data_download` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `apostila_id` (`apostila_id`),
  KEY `pedido_id` (`pedido_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `downloads`
--

INSERT INTO `downloads` (`id`, `usuario_id`, `apostila_id`, `pedido_id`, `data_download`) VALUES
(1, 2, 6, 8, '2026-03-20 14:48:42'),
(2, 3, 6, 15, '2026-03-21 01:31:44'),
(3, 5, 7, 24, '2026-03-24 01:58:57'),
(4, 6, 7, 25, '2026-03-24 02:05:20'),
(5, 7, 7, 29, '2026-03-26 12:21:07'),
(6, 8, 8, 1000, '2026-03-27 18:19:39');

-- --------------------------------------------------------

--
-- Estrutura para tabela `itens_pedido`
--

DROP TABLE IF EXISTS `itens_pedido`;
CREATE TABLE IF NOT EXISTS `itens_pedido` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pedido_id` int DEFAULT NULL,
  `apostila_id` int DEFAULT NULL,
  `quantidade` int DEFAULT '1',
  `preco` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `pedido_id` (`pedido_id`),
  KEY `apostila_id` (`apostila_id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `itens_pedido`
--

INSERT INTO `itens_pedido` (`id`, `pedido_id`, `apostila_id`, `quantidade`, `preco`) VALUES
(8, 8, 6, 1, 25.00),
(9, 9, 6, 1, 25.00),
(10, 10, 6, 1, 25.00),
(11, 11, 6, 1, 25.00),
(12, 12, 6, 1, 25.00),
(13, 13, 6, 1, 25.00),
(14, 14, 6, 1, 25.00),
(15, 15, 6, 1, 25.00),
(16, 16, 6, 1, 25.00),
(19, 19, 6, 1, 25.00),
(24, 24, 7, 1, 25.00),
(25, 25, 7, 1, 25.00),
(26, 26, 7, 1, 25.00),
(27, 27, 7, 1, 25.00),
(28, 28, 7, 1, 25.00),
(29, 29, 7, 1, 25.00),
(30, 30, 8, 1, 25.00),
(31, 31, 8, 1, 25.00),
(32, 32, 8, 1, 25.00),
(33, 33, 8, 1, 25.00),
(34, 34, 8, 1, 25.00),
(35, 35, 8, 1, 25.00),
(36, 1000, 8, 1, 25.00),
(37, 1001, 9, 1, 26.50),
(38, 1002, 8, 1, 25.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `movimentacao_estoque`
--

DROP TABLE IF EXISTS `movimentacao_estoque`;
CREATE TABLE IF NOT EXISTS `movimentacao_estoque` (
  `id` int NOT NULL AUTO_INCREMENT,
  `apostila_id` int DEFAULT NULL,
  `tipo` enum('entrada','saida') COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantidade` int NOT NULL,
  `data_movimento` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `apostila_id` (`apostila_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `movimentacao_estoque`
--

INSERT INTO `movimentacao_estoque` (`id`, `apostila_id`, `tipo`, `quantidade`, `data_movimento`) VALUES
(1, 9, 'saida', 1, '2026-03-27 18:35:56'),
(2, 8, 'saida', 1, '2026-03-28 22:10:23');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pagamentos`
--

DROP TABLE IF EXISTS `pagamentos`;
CREATE TABLE IF NOT EXISTS `pagamentos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pedido_id` int DEFAULT NULL,
  `metodo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cartao',
  `status` enum('pendente','aprovado','recusado') COLLATE utf8mb4_unicode_ci DEFAULT 'pendente',
  `valor` decimal(10,2) NOT NULL,
  `codigo_transacao` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qr_code_pix` text COLLATE utf8mb4_unicode_ci,
  `linha_digitavel_boleto` text COLLATE utf8mb4_unicode_ci,
  `data_pagamento` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pedido_id` (`pedido_id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pagamentos`
--

INSERT INTO `pagamentos` (`id`, `pedido_id`, `metodo`, `status`, `valor`, `codigo_transacao`, `qr_code_pix`, `linha_digitavel_boleto`, `data_pagamento`) VALUES
(1, 1, 'pix', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-20 02:24:17'),
(2, 2, 'pix', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-20 02:22:56'),
(3, 3, '', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-20 10:53:23'),
(4, 4, '', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-20 11:05:30'),
(5, 5, 'pix', 'aprovado', 35.00, NULL, NULL, NULL, '2026-03-20 13:02:54'),
(6, 6, 'pix', 'aprovado', 35.00, NULL, NULL, NULL, '2026-03-20 13:53:18'),
(7, 7, '', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-20 14:13:07'),
(8, 8, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-20 14:22:14'),
(9, 9, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-20 14:31:06'),
(10, 10, 'pix', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-20 14:31:39'),
(11, 11, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-20 14:33:36'),
(12, 12, 'pix', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-20 14:41:49'),
(13, 13, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-20 14:47:44'),
(14, 14, 'boleto', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-21 01:32:57'),
(15, 15, 'pix', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-21 01:26:49'),
(16, 16, 'boleto', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-21 01:33:00'),
(17, 17, 'boleto', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-21 01:37:16'),
(18, 18, 'boleto', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-21 01:40:38'),
(19, 19, 'pix', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-21 01:42:05'),
(20, 20, '', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-21 01:59:39'),
(21, 21, 'boleto', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-21 01:59:40'),
(22, 22, 'boleto', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-21 02:02:23'),
(23, 23, '', 'aprovado', 49.90, NULL, NULL, NULL, '2026-03-24 01:41:58'),
(24, 24, 'pix', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-24 01:58:44'),
(25, 25, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-24 02:04:29'),
(26, 26, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-26 11:19:16'),
(27, 27, 'pix', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-26 12:15:36'),
(28, 28, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-26 12:19:06'),
(29, 29, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-26 12:20:53'),
(30, 30, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-26 12:46:27'),
(31, 31, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-26 12:53:53'),
(32, 32, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-26 12:59:07'),
(33, 33, '', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-26 13:02:22'),
(34, 34, 'credito', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-26 13:11:33'),
(35, 35, 'cartao', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-26 13:16:23'),
(37, 1, 'debito', 'aprovado', 50.00, NULL, NULL, NULL, '2026-03-26 14:40:48'),
(38, 1000, 'cartao', 'aprovado', 25.00, NULL, NULL, NULL, '2026-03-27 18:19:18'),
(39, 1001, 'boleto', 'aprovado', 26.50, NULL, NULL, NULL, '2026-03-27 18:36:12'),
(40, 1002, 'pix', 'pendente', 25.00, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

DROP TABLE IF EXISTS `pedidos`;
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int DEFAULT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `status` enum('pendente','pago','cancelado') COLLATE utf8mb4_unicode_ci DEFAULT 'pendente',
  `data_pedido` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1003 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `valor_total`, `status`, `data_pedido`) VALUES
(1, 1, 49.90, 'pago', '2026-03-20 00:48:58'),
(2, 1, 49.90, 'pago', '2026-03-20 02:05:24'),
(3, 2, 49.90, 'pago', '2026-03-20 10:51:40'),
(4, 2, 49.90, 'pago', '2026-03-20 11:02:21'),
(5, 2, 35.00, 'pago', '2026-03-20 13:02:20'),
(6, 2, 35.00, 'pago', '2026-03-20 13:53:02'),
(7, 2, 49.90, 'pago', '2026-03-20 14:12:45'),
(8, 2, 25.00, 'pago', '2026-03-20 14:22:00'),
(9, 2, 25.00, 'pago', '2026-03-20 14:30:59'),
(10, 2, 25.00, 'pago', '2026-03-20 14:31:32'),
(11, 2, 25.00, 'pago', '2026-03-20 14:33:27'),
(12, 2, 25.00, 'pago', '2026-03-20 14:41:42'),
(13, 2, 25.00, 'pago', '2026-03-20 14:47:37'),
(14, 3, 25.00, 'pago', '2026-03-21 01:16:50'),
(15, 3, 25.00, 'pago', '2026-03-21 01:25:54'),
(16, 2, 25.00, 'pago', '2026-03-21 01:32:28'),
(17, 3, 49.90, 'pago', '2026-03-21 01:36:54'),
(18, 3, 49.90, 'pago', '2026-03-21 01:40:23'),
(19, 3, 25.00, 'pago', '2026-03-21 01:41:55'),
(20, 3, 49.90, 'pago', '2026-03-21 01:48:21'),
(21, 2, 49.90, 'pago', '2026-03-21 01:58:36'),
(22, 4, 49.90, 'pago', '2026-03-21 02:01:38'),
(23, 5, 49.90, 'pago', '2026-03-24 01:41:38'),
(24, 5, 25.00, 'pago', '2026-03-24 01:58:20'),
(25, 6, 25.00, 'pago', '2026-03-24 02:03:36'),
(26, 2, 25.00, 'pago', '2026-03-26 11:15:58'),
(27, 2, 25.00, 'pago', '2026-03-26 12:14:39'),
(28, 2, 25.00, 'pago', '2026-03-26 12:18:37'),
(29, 7, 25.00, 'pago', '2026-03-26 12:20:28'),
(30, 7, 25.00, 'pago', '2026-03-26 12:46:12'),
(31, 7, 25.00, 'pago', '2026-03-26 12:53:35'),
(32, 7, 25.00, 'pago', '2026-03-26 12:58:55'),
(33, 7, 25.00, 'pago', '2026-03-26 13:02:14'),
(34, 7, 25.00, 'pago', '2026-03-26 13:11:26'),
(35, 7, 25.00, 'pago', '2026-03-26 13:16:18'),
(999, NULL, 50.00, 'pago', '2026-03-26 14:41:14'),
(1000, 8, 25.00, 'pago', '2026-03-27 18:18:47'),
(1001, 8, 26.50, 'pago', '2026-03-27 18:35:56'),
(1002, 2, 25.00, 'pendente', '2026-03-28 22:10:23');

-- --------------------------------------------------------

--
-- Estrutura para tabela `recuperacao_senha`
--

DROP TABLE IF EXISTS `recuperacao_senha`;
CREATE TABLE IF NOT EXISTS `recuperacao_senha` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiracao` datetime NOT NULL,
  `usado` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `recuperacao_senha`
--

INSERT INTO `recuperacao_senha` (`id`, `email`, `token`, `expiracao`, `usado`) VALUES
(1, 'valdemir.m@aluno.ifsc.edu.br', '4792f89fa9d93550289b95b9037fb18a2ba2bbd6a9f93fd4fd', '2026-03-20 11:25:19', 0),
(2, 'valdemir.m@aluno.ifsc.edu.br', '17bf6e59ec554c2f668ab174bcbb0ee8e2efef148f88ac1933', '2026-03-20 11:26:14', 0),
(3, 'valdemir.m@aluno.ifsc.edu.br', '5931462cf5ea07568351e39489720876712fd8b33c7f798ba0', '2026-03-23 18:28:44', 0),
(4, 'valdemir.m@aluno.ifsc.edu.br', '63967f034c33d6242fac60b070bea0b7721fd86a91eb26a6fd', '2026-03-23 18:30:11', 0),
(5, 'valdemir.m@aluno.ifsc.edu.br', '3a6ea5a823f0e63dff79321b01bbf3011598db691a3fd9a955', '2026-03-23 18:32:38', 0),
(6, 'valdemir.m@aluno.ifsc.edu.br', '8e94616f1a08d526022674557c8e26f4a65a89e0c45bfef383', '2026-03-23 18:34:21', 0),
(7, 'valdemir.m@aluno.ifsc.edu.br', 'bc3b6bfaef0265d716d186540d02ce6a88539a0ab2db25d1d8', '2026-03-23 18:34:37', 0),
(8, 'valdemir.m@aluno.ifsc.edu.br', '7258ee52f660c297c179cf70407b0cbe740e4f71b557bbdf66', '2026-03-23 18:40:08', 0),
(9, 'valdemir.m@aluno.ifsc.edu.br', 'a71575c9459c77ebb80b5dedc3c0dacc2f9e8ff247bb0c25cb', '2026-03-23 18:40:28', 0),
(10, 'valdemir.m@aluno.ifsc.edu.br', 'bb623aaa9eac870edc8bf81d8ef6933d91dbd1333c9ff331cf', '2026-03-23 18:46:47', 0),
(11, 'valdemir.m@aluno.ifsc.edu.br', '32776260a508318762fd827a916ef77611ed9c534427953900', '2026-03-23 18:46:52', 0),
(12, 'valdemir.m@aluno.ifsc.edu.br', 'a5bf1643422e578f2f971728c1b95f7a6aba7da3763ae146f4', '2026-03-23 18:46:56', 0),
(13, 'valdemir.m@aluno.ifsc.edu.br', 'bec48d65e4ba51dcc388b46843e3cf7a4a60224620c970787c', '2026-03-23 18:52:46', 0),
(14, 'valdemir.m@aluno.ifsc.edu.br', '3e42a61bee4fe67318e4766ec64e89645dbc0b5fe11c143b8b', '2026-03-23 18:53:45', 0),
(15, 'didovisk.marques@hotmail.com', '913aab76f20a40efe0fdf6db0db036a26715fc851fa301c77c', '2026-03-23 18:59:29', 0),
(16, 'didovisk.marques@hotmail.com', '81bd77468c821dd5bbbd19420c1195a984731acbc2b519cde9', '2026-03-23 18:59:39', 0),
(17, 'valdemir.m@aluno.ifsc.edu.br', 'c8678f84f556d5d6b22f15cc539d55a58a348aeb4aa56f6707', '2026-03-23 19:00:27', 0),
(18, 'didovisk.marques@hotmail.com', '4a1dd1533b68f463e371909f85c9776dbccb75cda84337d297', '2026-03-23 19:00:38', 0),
(19, 'valdemir.m@aluno.ifsc.edu.br', '8ddb5fbe4382d75a6542ccce47cb555ffa2117107ce98e2c9f', '2026-03-23 20:28:17', 0),
(20, 'valdemir.m@aluno.ifsc.edu.br', '4a131adb96479e854433d3e9f40f4ddeb2a3b10281e00733a2', '2026-03-23 20:28:23', 0),
(21, 'valdemir.m@aluno.ifsc.edu.br', 'aec9371c562645aa09e7fae086501c67c16b8b2aaefe90bb9e68ec75ede3463c', '2026-03-23 21:00:52', 0),
(22, 'valdemir.m@aluno.ifsc.edu.br', 'ccf30d1af0de64210f7f4d08209f27642a2feb8235d1e7f3de01ea8704760e2e', '2026-03-23 21:01:50', 0),
(23, 'valdemir.m@aluno.ifsc.edu.br', 'b99019e0f0c1d0d4593f0c12243faaf74b10cd6de3d2fdff039523a5859ccdc0', '2026-03-23 21:03:32', 0),
(24, 'valdemir.m@aluno.ifsc.edu.br', '3a05979c2e2976e2a14eef2b65ae562dea1d01632e035bcb20b5473a22e6b279', '2026-03-23 21:03:37', 0),
(25, 'valdemir.m@aluno.ifsc.edu.br', '50652b8844493964c8048999f78be8cfcbf0d427301617c0cfe1c444e522e6ef', '2026-03-23 21:11:32', 0),
(26, 'valdemir.m@aluno.ifsc.edu.br', 'de41b4d19c18a9121117d95638ded3a639301ba1419dd7ed228397df2d69b37d', '2026-03-23 21:11:41', 0),
(27, 'valdemir.m@aluno.ifsc.edu.br', '32e8b2e87c15667e9382b7a4d3c9d34c6b10423179db935eb646f6ef4953fe73', '2026-03-23 21:12:43', 0),
(28, 'valdemir.m@aluno.ifsc.edu.br', '034740dd56905c0d5a103b7c8e49e50419c520b4ca502295b220369c7e0f21de', '2026-03-23 21:12:51', 0),
(29, 'valdemir.m@aluno.ifsc.edu.br', 'daeb1d6f1017c3b7f29373f49e6de6bd3d3b513eb2149238f25cd28375d69579', '2026-03-23 21:19:27', 0),
(30, 'valdemir.m@aluno.ifsc.edu.br', '2edb4fb3364769305d4194e36484663670a97d41b63134bdfc72c0453de618bd', '2026-03-23 21:19:43', 0),
(31, 'valdemir.m@aluno.ifsc.edu.br', 'ce0143d4840c3ed06685237ff26b8671678a24c0f187f49aca7d99ca6f20e332', '2026-03-23 21:19:51', 0),
(32, 'valdemir.m@aluno.ifsc.edu.br', '2c1b82da452051eda8940524ba1549f7091b6a6f3ce483ee7d197ab3fe50046e', '2026-03-23 21:28:22', 0),
(33, 'valdemir.m@aluno.ifsc.edu.br', '0c24365ed14ccf9a31cedc6401633c6f0acc33f10382c1a798738568f67381f4', '2026-03-23 21:28:31', 0),
(34, 'valdemir.m@aluno.ifsc.edu.br', 'fe2cb4f2b9c09474e077a5f953749d79b07db206320d5b837affbb4f61242940', '2026-03-23 21:28:35', 0),
(35, 'valdemir.m@aluno.ifsc.edu.br', 'd5fb0cfeb655248821109f717e17e7cbace6d136d9f5e46f5e69435e3676a520', '2026-03-23 21:31:50', 0),
(36, 'valdemir.m@aluno.ifsc.edu.br', 'a225c240ee3d873be5c0ba9958eacbf3dcaf62acf3bcdf20faa913f8d7d1a6bd', '2026-03-23 21:31:56', 0),
(37, 'valdemir.m@aluno.ifsc.edu.br', '254b097bfd437be2a8a980311bcec86c46ad7146b3be4f02406f697091cfcde6', '2026-03-23 21:32:06', 0),
(38, 'valdemir.m@aluno.ifsc.edu.br', 'f26228099bc39d56a9fc7d523c1cf0f9fa8ac46a1d8ac38af63feda651eb3dd2', '2026-03-24 00:20:16', 0),
(39, 'valdemir.m@aluno.ifsc.edu.br', '4c5fda7d278fa25c5a59ef04ad711a449d5af7eb26cffe7e5f62e93cf6fb3dc6', '2026-03-24 00:20:29', 0),
(40, 'valdemir.m@aluno.ifsc.edu.br', '42db7803dc80660053402f4202b751dd9dd20a5ce8684f40b2cbef16b88e30aa', '2026-03-27 16:15:05', 0),
(41, 'valdemir.m@aluno.ifsc.edu.br', '5b5200cd300c1513253aa5a57004a90f0fffb022d4ae54c182b6a87e3826ccae', '2026-03-27 16:16:42', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `relatorio_financeiro`
--

DROP TABLE IF EXISTS `relatorio_financeiro`;
CREATE TABLE IF NOT EXISTS `relatorio_financeiro` (
  `id` int NOT NULL AUTO_INCREMENT,
  `data_referencia` date DEFAULT NULL,
  `total_vendas` decimal(10,2) DEFAULT '0.00',
  `total_pedidos` int DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `data_referencia` (`data_referencia`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `relatorio_financeiro`
--

INSERT INTO `relatorio_financeiro` (`id`, `data_referencia`, `total_vendas`, `total_pedidos`) VALUES
(1, '2026-03-26', 150.00, 6),
(7, '2026-03-27', 51.50, 2);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tokens_download`
--

DROP TABLE IF EXISTS `tokens_download`;
CREATE TABLE IF NOT EXISTS `tokens_download` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int DEFAULT NULL,
  `apostila_id` int DEFAULT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expiracao` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `usuario_id` (`usuario_id`),
  KEY `apostila_id` (`apostila_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `tokens_download`
--

INSERT INTO `tokens_download` (`id`, `usuario_id`, `apostila_id`, `token`, `expiracao`) VALUES
(1, 2, 7, '66888d6d28f8600d3ca8f22d713f6cb9', '2026-03-28 09:15:36'),
(2, 2, 7, '258a1a96882a1ff0a7b9935a49149938', '2026-03-28 09:19:06'),
(3, 7, 7, '3bbfcf22642f5bbc56402d92cf466f9a', '2026-03-28 09:20:53'),
(4, 7, 8, '7b365075e79af7b3fc44ea0e5b150043', '2026-03-28 09:46:27'),
(5, 7, 8, 'c4c736cf785c2a5cc5bab5f09e489e45', '2026-03-28 09:53:53'),
(6, 7, 8, '6a73c181802557698a0c978184f03764', '2026-03-28 09:59:07'),
(7, 7, 8, 'b37d74cfa3cd5435c004c5455090d6d8', '2026-03-28 10:02:22'),
(8, 7, 8, 'a31ba96b502aa3ccf412b36bde7942ed', '2026-03-28 10:11:33'),
(9, 7, 8, 'f17c9857b2892a76140ec1aa9b713119', '2026-03-28 10:16:23'),
(10, 8, 8, '6fcc0a21d67da149b2c753e3789676eb', '2026-03-29 15:19:18'),
(11, 8, 9, '8ab73a38400bb46f0d0ac25ae4f8d02c', '2026-03-29 15:36:12');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `senha` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('cliente','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'cliente',
  `status` tinyint(1) DEFAULT '1',
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`, `status`, `data_criacao`) VALUES
(1, 'Dono do Site', 'admin@apostilas2026.com', 'administrador@1925', 'admin', 1, '2026-03-19 13:27:46'),
(2, 'Vlade', 'valdemir.m@aluno.ifsc.edu.br', 'sjwLC8211', 'cliente', 1, '2026-03-20 10:51:14'),
(3, 'Marcos Silva', 'marcos@gmail.com', 'marcos12', 'cliente', 1, '2026-03-21 01:15:46'),
(4, 'Maria Rita', 'maria@gmail.com', 'maria123', 'cliente', 1, '2026-03-21 02:01:02'),
(5, 'didovisk', 'didovisk.marques@hotmail.com', 'sjwLC8211', 'cliente', 1, '2026-03-23 20:56:18'),
(6, 'Gencen Abellino', 'gencen@gmail.com', 'Floripa#2468', 'cliente', 1, '2026-03-24 02:03:32'),
(7, 'Ribamar Silva', 'ribamar@gmail.com', 'ribamar123', 'cliente', 1, '2026-03-26 12:20:09'),
(8, 'Tonico Costa', 'tonico@gmail.com', 'tonico123', 'cliente', 1, '2026-03-27 18:18:13');

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `downloads`
--
ALTER TABLE `downloads`
  ADD CONSTRAINT `downloads_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `downloads_ibfk_2` FOREIGN KEY (`apostila_id`) REFERENCES `apostilas` (`id`),
  ADD CONSTRAINT `downloads_ibfk_3` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`);

--
-- Restrições para tabelas `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD CONSTRAINT `itens_pedido_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `itens_pedido_ibfk_2` FOREIGN KEY (`apostila_id`) REFERENCES `apostilas` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `movimentacao_estoque`
--
ALTER TABLE `movimentacao_estoque`
  ADD CONSTRAINT `movimentacao_estoque_ibfk_1` FOREIGN KEY (`apostila_id`) REFERENCES `apostilas` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD CONSTRAINT `pagamentos_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `recuperacao_senha`
--
ALTER TABLE `recuperacao_senha`
  ADD CONSTRAINT `recuperacao_senha_ibfk_1` FOREIGN KEY (`email`) REFERENCES `usuarios` (`email`) ON DELETE CASCADE;

--
-- Restrições para tabelas `tokens_download`
--
ALTER TABLE `tokens_download`
  ADD CONSTRAINT `tokens_download_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `tokens_download_ibfk_2` FOREIGN KEY (`apostila_id`) REFERENCES `apostilas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
