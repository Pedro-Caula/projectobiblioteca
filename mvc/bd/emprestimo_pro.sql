-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 01-Maio-2026 às 22:01
-- Versão do servidor: 10.1.36-MariaDB
-- versão do PHP: 7.0.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `emprestimo_pro`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `administrador`
--

CREATE TABLE `administrador` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `administrador`
--

INSERT INTO `administrador` (`id`, `nome`, `email`, `senha`, `imagem`) VALUES
(1, 'Luzolo AntÃ³nio', 'luzoloantonio@gmail.com', '$2y$10$CGUDuv8jqAGatE7.sQIAeuz/0J.kCfLb31Fn1gk3G1HVqfRvqZPqC', 'img_69dc0d7851822.jpg'),
(4, 'pedro caula', 'p@gmail.com', '$2y$10$hWFbASio2XZf8MzYXjsuOuMe9Xro6zRS87BRNg2kImz5lgINoISHi', 'img_69f09083cf632.jpg');

-- --------------------------------------------------------

--
-- Estrutura da tabela `bibliotecario`
--

CREATE TABLE `bibliotecario` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `bibliotecario`
--

INSERT INTO `bibliotecario` (`id`, `nome`, `email`, `senha`, `imagem`) VALUES
(0, 'ANA', 'a@gmail.com', '$2y$10$iYcIFRtdOjTMJpQF8RexP.rhpnWFdqx7G/SYqyktCnGGGyx4e/cia', 'img_69db9e5f69351.jpg');

-- --------------------------------------------------------

--
-- Estrutura da tabela `emprestimos`
--

CREATE TABLE `emprestimos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `livro_id` int(11) DEFAULT NULL,
  `data_emprestimo` date DEFAULT NULL,
  `data_devolucao` date DEFAULT NULL,
  `status` enum('pendente','aprovado','cancelado','devolvido') DEFAULT 'pendente'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `emprestimos`
--

INSERT INTO `emprestimos` (`id`, `usuario_id`, `livro_id`, `data_emprestimo`, `data_devolucao`, `status`) VALUES
(3, 3, 1, '2026-04-28', '2026-05-03', 'devolvido'),
(4, 1, 1, '2026-05-01', '2026-05-06', 'pendente');

-- --------------------------------------------------------

--
-- Estrutura da tabela `livros`
--

CREATE TABLE `livros` (
  `id` int(11) NOT NULL,
  `categoria` varchar(255) NOT NULL,
  `titulo` varchar(200) DEFAULT NULL,
  `autor` varchar(200) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `pdf` varchar(255) DEFAULT NULL,
  `quantidade` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `livros`
--

INSERT INTO `livros` (`id`, `categoria`, `titulo`, `autor`, `imagem`, `pdf`, `quantidade`) VALUES
(1, '1', 'o senhor', 'manuel', '', '', 1),
(2, '', 'o senhor', 'manuel', '1776010005_@.jpg', '1776010005_Ministerio_Espiritual_do_Pastor.pdf', 1),
(3, '', 'uo', 'pedro', '', '', 1),
(4, '', 'opa', 'manuel', '', '', 1),
(5, '', 'menor', 'pedro', '1777583293_@ngÃ¸l@.jpg', '1777583293_0000000000000000.png', 4),
(8, '1', 'a arvore', 'pedro', '1777664447_@ngÃ¸l@.jpg', '1777664447_Estudo_Profeta_Verdadeiro_e_Falso.pdf', 2);

-- --------------------------------------------------------

--
-- Estrutura da tabela `mensagem`
--

CREATE TABLE `mensagem` (
  `id` int(11) NOT NULL,
  `mensagem` text,
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usuario_id` int(11) DEFAULT NULL,
  `tipo` enum('usuario','admin') DEFAULT 'usuario'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `mensagem`
--

INSERT INTO `mensagem` (`id`, `mensagem`, `criado_em`, `usuario_id`, `tipo`) VALUES
(1, 'fhfgjj', '2026-04-28 09:04:49', 1, 'usuario'),
(3, 'fgdfhjj', '2026-04-28 09:16:19', 3, 'usuario'),
(4, 'hghftrtrrt', '2026-04-28 09:32:09', 3, 'admin'),
(6, 'ola', '2026-04-28 10:44:14', 3, 'usuario');

-- --------------------------------------------------------

--
-- Estrutura da tabela `reselva`
--

CREATE TABLE `reselva` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `livro_id` int(11) DEFAULT NULL,
  `data_reselva` date DEFAULT NULL,
  `status` enum('pendente','aprovado','cancelado') DEFAULT 'pendente'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `reselva`
--

INSERT INTO `reselva` (`id`, `usuario_id`, `livro_id`, `data_reselva`, `status`) VALUES
(1, 3, 2, '2026-04-24', 'cancelado');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tbcategoria`
--

CREATE TABLE `tbcategoria` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `tbcategoria`
--

INSERT INTO `tbcategoria` (`id`, `nome`) VALUES
(1, 'love');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(200) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `imagem`) VALUES
(1, 'pedro caula', 'caula@gmail.com', '$2y$10$TTG96/1ZR2tVgfR6818P.OVce0yVfG7eripEAPelN4zY84/Tp2nUu', 'img_69e35c2b5a2ec.jpg'),
(2, 'manuel domongos', 'manuel@gmail', '$2y$10$JfcqLVzLrgUk/IgWmTSbLuUvCvl3WEmNYbULe/jAIjAIuFIkl0ay6', 'img_69e9ed9be84f0.png'),
(3, 'ANA', 'p@gmail.com', '$2y$10$6Mpl6Hw143mSeNkN.1X05OIZw30L4PUpawWklsHRZoLTOG0XRW77S', 'img_69ee54166a672.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emprestimos`
--
ALTER TABLE `emprestimos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `livro_id` (`livro_id`);

--
-- Indexes for table `livros`
--
ALTER TABLE `livros`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mensagem`
--
ALTER TABLE `mensagem`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reselva`
--
ALTER TABLE `reselva`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbcategoria`
--
ALTER TABLE `tbcategoria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrador`
--
ALTER TABLE `administrador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `emprestimos`
--
ALTER TABLE `emprestimos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `livros`
--
ALTER TABLE `livros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mensagem`
--
ALTER TABLE `mensagem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reselva`
--
ALTER TABLE `reselva`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbcategoria`
--
ALTER TABLE `tbcategoria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Limitadores para a tabela `emprestimos`
--
ALTER TABLE `emprestimos`
  ADD CONSTRAINT `emprestimos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `emprestimos_ibfk_2` FOREIGN KEY (`livro_id`) REFERENCES `livros` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
