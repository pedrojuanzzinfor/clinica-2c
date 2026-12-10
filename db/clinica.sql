-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 06/12/2026 às 21:22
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
-- Banco de dados: `clinica`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `atendimentos_em_aberto`
--
-- Criação: 06/12/2026 às 12:37
-- Última atualização: 06/12/2026 às 18:02
--

CREATE TABLE `atendimentos_em_aberto` (
  `id` int(11) NOT NULL,
  `id_paciente` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELACIONAMENTOS PARA TABELAS `atendimentos_em_aberto`:
--   `id_paciente`
--       `pacientes` -> `id`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cargos`
--
-- Criação: 20/11/2026 às 17:11
--

CREATE TABLE `cargos` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELACIONAMENTOS PARA TABELAS `cargos`:
--

--
-- Despejando dados para a tabela `cargos`
--

INSERT INTO `cargos` (`id`, `nome`) VALUES
(1, 'Administrador'),
(2, 'Enfermeiro(a)'),
(3, 'Médico'),
(4, 'Recepcionista');

-- --------------------------------------------------------

--
-- Estrutura para tabela `cidade`
--
-- Criação: 20/11/2026 às 17:11
--

CREATE TABLE `cidade` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL,
  `id_estado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELACIONAMENTOS PARA TABELAS `cidade`:
--   `id_estado`
--       `estado` -> `id`
--

--
-- Despejando dados para a tabela `cidade`
--

INSERT INTO `cidade` (`id`, `nome`, `id_estado`) VALUES
(1, 'Fortaleza', 1),
(2, 'Várzea Alegre', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `estado`
--
-- Criação: 20/11/2026 às 17:11
--

CREATE TABLE `estado` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELACIONAMENTOS PARA TABELAS `estado`:
--

--
-- Despejando dados para a tabela `estado`
--

INSERT INTO `estado` (`id`, `nome`) VALUES
(1, 'Ceará'),
(2, 'Acre'),
(3, 'São Paulo');

-- --------------------------------------------------------

--
-- Estrutura para tabela `estado_civil`
--
-- Criação: 20/11/2026 às 17:11
--

CREATE TABLE `estado_civil` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL,
  `descricao_estadocivil` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELACIONAMENTOS PARA TABELAS `estado_civil`:
--

--
-- Despejando dados para a tabela `estado_civil`
--

INSERT INTO `estado_civil` (`id`, `nome`, `descricao_estadocivil`) VALUES
(1, 'Olhante', 'fica só de olho');

-- --------------------------------------------------------

--
-- Estrutura para tabela `historicos`
--
-- Criação: 06/12/2026 às 11:50
-- Última atualização: 06/12/2026 às 19:42
--

CREATE TABLE `historicos` (
  `id` int(11) NOT NULL,
  `queixa_principal` varchar(50) DEFAULT NULL,
  `relato_de_anamnese` varchar(50) DEFAULT NULL,
  `CID` varchar(10) DEFAULT NULL,
  `diagnostico` varchar(50) DEFAULT NULL,
  `relato_do_diagnostico` varchar(100) DEFAULT NULL,
  `medicamento_para_tratamento` varchar(200) DEFAULT NULL,
  `data_atendimento` date DEFAULT curdate(),
  `hora_fim_atendimento` timestamp NOT NULL DEFAULT current_timestamp(),
  `paciente_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELACIONAMENTOS PARA TABELAS `historicos`:
--   `paciente_id`
--       `pacientes` -> `id`
--

--
-- Despejando dados para a tabela `historicos`
--

INSERT INTO `historicos` (`id`, `queixa_principal`, `relato_de_anamnese`, `CID`, `diagnostico`, `relato_do_diagnostico`, `medicamento_para_tratamento`, `data_atendimento`, `hora_fim_atendimento`, `paciente_id`) VALUES
(1, 'vai matar papai', 'o jeito que voce joga', 'vai matar ', 'e o jeito que voce joga ', 'vai matar papai ', 'o jeito que voce joga vai matar papai', '2026-12-06', '2026-12-06 19:30:42', 1),
(2, 'vai matar papai', 'o jeito que voce joga', 'vai matar ', 'e o jeito que voce joga ', 'vai matar papai ', 'o jeito que voce joga vai matar papai', '2026-12-06', '2026-12-06 19:31:25', 1),
(3, 'erwrwer', 'rewrwer', 'wrerwe', 'rerwrw', 'RWERW', 'EWRWR', '2026-12-06', '2026-12-06 19:39:09', 1),
(4, 'fewfwfrew', '234234324', '2424234', '24324', '324234', '234224', '2026-12-06', '2026-12-06 19:42:54', 3);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pacientes`
--
-- Criação: 03/12/2026 às 12:11
--

CREATE TABLE `pacientes` (
  `nome` varchar(50) DEFAULT NULL,
  `data_nasc` date DEFAULT NULL,
  `genero` varchar(20) DEFAULT NULL,
  `cpf` int(11) DEFAULT NULL,
  `estado_civil_id` int(11) DEFAULT NULL,
  `CNS` int(11) DEFAULT NULL,
  `telefone` int(9) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `nome_da_mae` varchar(50) DEFAULT NULL,
  `id` int(11) NOT NULL,
  `naturalidade` varchar(50) NOT NULL,
  `escolaridade` varchar(50) NOT NULL,
  `nome_do_responsavel` varchar(50) NOT NULL,
  `endereco` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELACIONAMENTOS PARA TABELAS `pacientes`:
--   `estado_civil_id`
--       `estado_civil` -> `id`
--

--
-- Despejando dados para a tabela `pacientes`
--

INSERT INTO `pacientes` (`nome`, `data_nasc`, `genero`, `cpf`, `estado_civil_id`, `CNS`, `telefone`, `email`, `nome_da_mae`, `id`, `naturalidade`, `escolaridade`, `nome_do_responsavel`, `endereco`) VALUES
('23324234', '2424-03-04', 'masculino', 24, 1, 23423424, 43424232, '42342354353', '4424243', 1, '342342', '24334', '42321343223', ''),
('Pedro', '2006-06-06', 'masculino', 2147483647, 1, 2147483647, 2147483647, 'EmailDoPedr', 'Mãe', 2, 'Brasil', '', '', 'rua dos amores, várz'),
('pedro', '1211-02-12', 'feminino', 1231231231, 1, 34212424, 3245325, 'er345', '3242', 3, '353422', '35245', '23435', 'old');

-- --------------------------------------------------------

--
-- Estrutura para tabela `riscos`
--
-- Criação: 20/11/2026 às 17:11
--

CREATE TABLE `riscos` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL,
  `descricao_do_risco` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELACIONAMENTOS PARA TABELAS `riscos`:
--

--
-- Despejando dados para a tabela `riscos`
--

INSERT INTO `riscos` (`id`, `nome`, `descricao_do_risco`) VALUES
(1, 'Periculoso', 'É perigoso'),
(2, 'teste', 'teste'),
(3, 'teste', 'teste'),
(4, 'dificil', 'quando ta ruim');

-- --------------------------------------------------------

--
-- Estrutura para tabela `triagens`
--
-- Criação: 06/12/2026 às 13:46
-- Última atualização: 06/12/2026 às 19:42
--

CREATE TABLE `triagens` (
  `id` int(11) NOT NULL,
  `temperatura` varchar(5) NOT NULL,
  `pressao_arterial` varchar(10) NOT NULL,
  `frequencia_cardiaca` varchar(10) NOT NULL,
  `frequencia_respiratoria` varchar(10) NOT NULL,
  `teste_de_glicemia` varchar(3) NOT NULL,
  `peso` varchar(3) NOT NULL,
  `altura` varchar(3) NOT NULL,
  `IMC` varchar(5) NOT NULL,
  `alergias` varchar(30) NOT NULL,
  `comorbidades` varchar(40) NOT NULL,
  `observacoes` varchar(30) NOT NULL,
  `grau_de_risco` varchar(30) NOT NULL,
  `paciente_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELACIONAMENTOS PARA TABELAS `triagens`:
--   `paciente_id`
--       `pacientes` -> `id`
--   `paciente_id`
--       `pacientes` -> `id`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--
-- Criação: 02/12/2026 às 12:51
-- Última atualização: 06/12/2026 às 20:19
--

CREATE TABLE `usuarios` (
  `nome` varchar(50) DEFAULT NULL,
  `sobrenome` varchar(50) DEFAULT NULL,
  `data_nasc` date DEFAULT NULL,
  `genero` varchar(20) DEFAULT NULL,
  `cpf` int(11) DEFAULT NULL,
  `cargo_id` int(11) DEFAULT NULL,
  `CRM` int(6) DEFAULT NULL,
  `CNS` int(11) DEFAULT NULL,
  `celular` int(9) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `dataCadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `id` int(11) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `senha_hash` varchar(90) DEFAULT NULL,
  `status` varchar(10) DEFAULT 'Ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELACIONAMENTOS PARA TABELAS `usuarios`:
--   `cargo_id`
--       `cargos` -> `id`
--

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`nome`, `sobrenome`, `data_nasc`, `genero`, `cpf`, `cargo_id`, `CRM`, `CNS`, `celular`, `email`, `dataCadastro`, `id`, `criado_em`, `senha_hash`, `status`) VALUES
(NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 'oi', '2026-12-06 19:58:39', 15, '2026-12-06 19:58:39', '$2y$10$KkgQmz9JSZE8I8aSSvTkiu4TP0zFYtaMN4pNzgAyPfp.ZEIgPHtnm', 'Inativo'),
('Maria ', 'Clara', '2222-01-14', 'masculino', 2147483647, 1, 43434234, 79, 234423432, 'mariaclara@gmail.com', '2026-12-06 20:15:44', 16, '2026-12-06 20:15:44', '$2y$10$hTgeJ01PYwdzbHTRJjb8P.Ey7kJj52kWJ9MDnDYNTzPPPuEq8zYhm', 'Ativo'),
('JAKOB', 'PHELPS', '2011-11-11', 'masculino', 2147483647, 2, 43434234, 2147483647, 2147483647, 'jakob@gmail.com', '2026-12-06 20:19:36', 17, '2026-12-06 20:19:36', '$2y$10$/SN3DI.rHdaMzUpSD0EC5O6ZjRgW/YGt5hsZKi/A08/2AS2dP0wRm', 'Ativo');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `atendimentos_em_aberto`
--
ALTER TABLE `atendimentos_em_aberto`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_paciente` (`id_paciente`);

--
-- Índices de tabela `cargos`
--
ALTER TABLE `cargos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `cidade`
--
ALTER TABLE `cidade`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_estado` (`id_estado`);

--
-- Índices de tabela `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `estado_civil`
--
ALTER TABLE `estado_civil`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `historicos`
--
ALTER TABLE `historicos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`);

--
-- Índices de tabela `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `estado_civil_id` (`estado_civil_id`);

--
-- Índices de tabela `riscos`
--
ALTER TABLE `riscos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `triagens`
--
ALTER TABLE `triagens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cargo_id` (`cargo_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `atendimentos_em_aberto`
--
ALTER TABLE `atendimentos_em_aberto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de tabela `cargos`
--
ALTER TABLE `cargos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `cidade`
--
ALTER TABLE `cidade`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `estado`
--
ALTER TABLE `estado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `estado_civil`
--
ALTER TABLE `estado_civil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `historicos`
--
ALTER TABLE `historicos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `riscos`
--
ALTER TABLE `riscos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `triagens`
--
ALTER TABLE `triagens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `atendimentos_em_aberto`
--
ALTER TABLE `atendimentos_em_aberto`
  ADD CONSTRAINT `atendimentos_em_aberto_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `cidade`
--
ALTER TABLE `cidade`
  ADD CONSTRAINT `cidade_ibfk_1` FOREIGN KEY (`id_estado`) REFERENCES `estado` (`id`);

--
-- Restrições para tabelas `historicos`
--
ALTER TABLE `historicos`
  ADD CONSTRAINT `historicos_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`);

--
-- Restrições para tabelas `pacientes`
--
ALTER TABLE `pacientes`
  ADD CONSTRAINT `pacientes_ibfk_3` FOREIGN KEY (`estado_civil_id`) REFERENCES `estado_civil` (`id`);

--
-- Restrições para tabelas `triagens`
--
ALTER TABLE `triagens`
  ADD CONSTRAINT `triagens_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`),
  ADD CONSTRAINT `triagens_ibfk_2` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`);

--
-- Restrições para tabelas `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`cargo_id`) REFERENCES `cargos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
