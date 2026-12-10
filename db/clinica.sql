-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 11/12/2026 às 00:10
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

CREATE TABLE `atendimentos_em_aberto` (
  `id` int(11) NOT NULL,
  `id_paciente` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `cargos`
--

CREATE TABLE `cargos` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cargos`
--

INSERT INTO `cargos` (`id`, `nome`) VALUES
(1, 'administrador'),
(2, 'enfermeiro'),
(3, 'médico'),
(4, 'recepcionista');

-- --------------------------------------------------------

--
-- Estrutura para tabela `cidade`
--

CREATE TABLE `cidade` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL,
  `id_estado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cidade`
--

INSERT INTO `cidade` (`id`, `nome`, `id_estado`) VALUES
(1, 'Várzea Alegre', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `estado`
--

CREATE TABLE `estado` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `estado`
--

INSERT INTO `estado` (`id`, `nome`) VALUES
(1, 'Ceará'),
(2, 'Acre'),
(3, 'São Paulo'),
(4, 'Rio de Janeiro'),
(5, 'DISTRITO FEDERAL');

-- --------------------------------------------------------

--
-- Estrutura para tabela `estado_civil`
--

CREATE TABLE `estado_civil` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL,
  `descricao_estadocivil` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `estado_civil`
--

INSERT INTO `estado_civil` (`id`, `nome`, `descricao_estadocivil`) VALUES
(2, 'SOLTEIRO', 'solteiro'),
(3, 'CASADO', 'CASADO');

-- --------------------------------------------------------

--
-- Estrutura para tabela `historicos`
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
-- Despejando dados para a tabela `historicos`
--

INSERT INTO `historicos` (`id`, `queixa_principal`, `relato_de_anamnese`, `CID`, `diagnostico`, `relato_do_diagnostico`, `medicamento_para_tratamento`, `data_atendimento`, `hora_fim_atendimento`, `paciente_id`) VALUES
(1, 'dor no lugar especial', 'el;5433', '23432', 'idade', 'wel;werjkl', 'muitos', '2026-12-10', '2026-12-10 23:09:10', 5);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pacientes`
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
-- Despejando dados para a tabela `pacientes`
--

INSERT INTO `pacientes` (`nome`, `data_nasc`, `genero`, `cpf`, `estado_civil_id`, `CNS`, `telefone`, `email`, `nome_da_mae`, `id`, `naturalidade`, `escolaridade`, `nome_do_responsavel`, `endereco`) VALUES
('Coxinha de Frango', '2026-12-10', 'nao-binario', 32412412, 3, 45124535, 2147483647, 'coxinhaFrango@gostosa.com', 'mamae', 4, '342342', '', '', 'rua dos rosais'),
('Mamão com açucar', '2026-12-16', 'masculino', 324242, 3, 243424, 3242342, '	2423424', 'mamae', 5, '23423423', 'Ensino Médio incompleto', 'Vovó', 'Varzea Alegre');

-- --------------------------------------------------------

--
-- Estrutura para tabela `riscos`
--

CREATE TABLE `riscos` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) DEFAULT NULL,
  `descricao_do_risco` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `riscos`
--

INSERT INTO `riscos` (`id`, `nome`, `descricao_do_risco`) VALUES
(1, 'URGENTE', 'risco urgente'),
(2, 'POUCO URGENTE', 'um pouco urgente'),
(3, 'EMERGÊNCIA', 'emergente');

-- --------------------------------------------------------

--
-- Estrutura para tabela `triagens`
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

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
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
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`nome`, `sobrenome`, `data_nasc`, `genero`, `cpf`, `cargo_id`, `CRM`, `CNS`, `celular`, `email`, `dataCadastro`, `id`, `criado_em`, `senha_hash`, `status`) VALUES
(NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 'oi', '2026-12-10 22:31:33', 21, '2026-12-10 22:31:33', '$2y$10$5JW6bpg.pxQe8g0aAGp2Mez.9OdQjYzfRmzSEZShMi79BXm1z9Z3G', 'Inativo'),
('Jose', 'Fiuza', '2026-12-06', 'masculino', 2147483647, 1, 32131, 2147483647, 3242342, 'administrador@gmail.com', '2026-12-10 22:44:24', 22, '2026-12-10 22:44:24', '$2y$10$16ho5d3ubFEdeGZPd4S6HOyh/nXTL7zezYqWFSvHWZV1X9MNaeIJ6', 'Ativo'),
('Maria', 'Jose', '2026-12-09', 'masculino', 2147483647, 1, 32131, 2147483647, 2342342, 'enfermeiro@gmail.com', '2026-12-10 22:45:58', 23, '2026-12-10 22:45:58', '$2y$10$4VNbgvJCKtLBUIdkOra1.egq3FWCh/sWmXwraAD8FIxp6fLda47rC', 'Inativo'),
('Maria', 'Jose', '2026-12-02', 'masculino', 2147483647, 2, 32131, 2147483647, 321321321, 'enfermeiro@gmail.com', '2026-12-10 22:46:31', 24, '2026-12-10 22:46:31', '$2y$10$dKfqCInXAg4mm/KAVNQwY.Djt3r5eEOz8eI2psIf0CToKK3jRvy/e', 'Ativo'),
('Silderlandio', 'landim', '2026-12-02', 'masculino', 2147483647, 4, 32131, 2147483647, 321321321, 'recepcionista@gmail.com', '2026-12-10 22:48:18', 25, '2026-12-10 22:48:18', '$2y$10$mGoNQOsSZUxfZtQpo06OLetrLZ2fmQTvBRvDdz/KfR1ile.kVwNgm', 'Ativo'),
('Jose', 'Iran', '2026-12-02', 'masculino', 2147483647, 3, 32131, 2147483647, 321321321, 'medico@gmail.com', '2026-12-10 22:49:05', 26, '2026-12-10 22:49:05', '$2y$10$K9Eyw6w0O83A/OcU7VZ4n.wk1qofySng60Pu5l6reLaVQtIUEpORO', 'Ativo');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `cargos`
--
ALTER TABLE `cargos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `cidade`
--
ALTER TABLE `cidade`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `estado`
--
ALTER TABLE `estado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `estado_civil`
--
ALTER TABLE `estado_civil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `historicos`
--
ALTER TABLE `historicos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `riscos`
--
ALTER TABLE `riscos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `triagens`
--
ALTER TABLE `triagens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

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
