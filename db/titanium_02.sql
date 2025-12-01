-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 28/04/2025 às 06:39
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `titanium_02`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `funcionarios`
--

CREATE TABLE `funcionarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `cpf` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `setor` varchar(100) NOT NULL,
  `codigo_verificacao` int(11) NOT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `funcionarios`
--

INSERT INTO `funcionarios` (`id`, `nome`, `cpf`, `email`, `telefone`, `setor`, `codigo_verificacao`, `foto_perfil`, `senha`) VALUES
(2, 'Bernardo Henrique', '43646303816', 'bernardo.corte2731@gmail.com', '11945933293', 'diretor', 828484, '', '2731'),
(3, 'Bernardo Henrique', '43646303816', 'bb12bb@gmail.com', '11945933293', 'tecnico', 283633, 'asdfgh', '1234'),
(4, 'wertyujik', '436463', 'bb@gmail.com', '2147483647', 'tecnico', 377207, '', '2345');

-- --------------------------------------------------------

--
-- Estrutura para tabela `notificacoes_tarefas`
--

CREATE TABLE `notificacoes_tarefas` (
  `id` int(11) NOT NULL,
  `id_tarefa` int(11) DEFAULT NULL,
  `status` enum('Concluída','Pendente','Observação') NOT NULL,
  `observacao` text DEFAULT NULL,
  `data` timestamp NOT NULL DEFAULT current_timestamp(),
  `enviado_por` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `notificacoes_tarefas`
--

INSERT INTO `notificacoes_tarefas` (`id`, `id_tarefa`, `status`, `observacao`, `data`, `enviado_por`) VALUES
(32, 10, 'Concluída', '15 resistores', '2025-04-28 04:11:50', 3),
(33, 11, 'Concluída', 'aa', '2025-04-28 04:12:48', 3),
(34, 11, 'Concluída', 'aa', '2025-04-28 04:16:41', 3),
(35, 11, 'Concluída', '', '2025-04-28 04:22:06', 3),
(36, 10, 'Concluída', '17 resistergv', '2025-04-28 04:24:21', 4);

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `produto` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `fornecedor` varchar(255) DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `produto`, `descricao`, `fornecedor`, `preco`) VALUES
(1, 'Resistor', 'Uma peça que controla a energia recebida para que não queime outros aparelhos', 'Senai', 19.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tarefas`
--

CREATE TABLE `tarefas` (
  `id` int(11) NOT NULL,
  `tarefa` varchar(255) NOT NULL,
  `descricao` text NOT NULL,
  `funcionario_id` int(11) NOT NULL,
  `data_inicial` date NOT NULL,
  `prazo` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tarefas`
--

INSERT INTO `tarefas` (`id`, `tarefa`, `descricao`, `funcionario_id`, `data_inicial`, `prazo`) VALUES
(10, 'Resistores', 'Verificar a quantidade de resistores', 4, '2025-04-28', '2025-04-12'),
(11, 'aaaa', 'aaaa', 3, '2025-04-28', '1111-11-11');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `notificacoes_tarefas`
--
ALTER TABLE `notificacoes_tarefas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tarefa` (`id_tarefa`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `tarefas`
--
ALTER TABLE `tarefas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `funcionario_id` (`funcionario_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `notificacoes_tarefas`
--
ALTER TABLE `notificacoes_tarefas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `tarefas`
--
ALTER TABLE `tarefas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `notificacoes_tarefas`
--
ALTER TABLE `notificacoes_tarefas`
  ADD CONSTRAINT `notificacoes_tarefas_ibfk_1` FOREIGN KEY (`id_tarefa`) REFERENCES `tarefas` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `tarefas`
--
ALTER TABLE `tarefas`
  ADD CONSTRAINT `tarefas_ibfk_1` FOREIGN KEY (`funcionario_id`) REFERENCES `funcionarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
