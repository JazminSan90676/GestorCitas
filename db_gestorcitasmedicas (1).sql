/*
 Navicat Premium Data Transfer

 Source Server         : db_GestorCitasMedicas
 Source Server Type    : MySQL
 Source Server Version : 50715
 Source Host           : localhost:3306
 Source Schema         : db_gestorcitasmedicas

 Target Server Type    : MySQL
 Target Server Version : 50715
 File Encoding         : 65001

 Date: 03/11/2025 11:52:06
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for bitcitas
-- ----------------------------
DROP TABLE IF EXISTS `bitcitas`;
CREATE TABLE `bitcitas`  (
  `eCodCita` int(11) NOT NULL AUTO_INCREMENT,
  `eCodPaciente` int(11) NULL DEFAULT NULL,
  `eCodMedico` int(11) NULL DEFAULT NULL,
  `eCodEstadoCita` int(11) NULL DEFAULT NULL,
  `fhCita` datetime NOT NULL,
  `tMotivo` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  `bActiva` tinyint(1) NULL DEFAULT 1,
  PRIMARY KEY (`eCodCita`) USING BTREE,
  INDEX `fk_bitcitas_pacientes`(`eCodPaciente`) USING BTREE,
  INDEX `fk_bitcitas_medicos`(`eCodMedico`) USING BTREE,
  INDEX `fk_bitcitas_estadocita`(`eCodEstadoCita`) USING BTREE,
  CONSTRAINT `fk_bitcitas_estadocita` FOREIGN KEY (`eCodEstadoCita`) REFERENCES `catestadoscita` (`eCodEstadoCita`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_bitcitas_medicos` FOREIGN KEY (`eCodMedico`) REFERENCES `catmedicos` (`eCodMedico`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_bitcitas_pacientes` FOREIGN KEY (`eCodPaciente`) REFERENCES `catpacientes` (`eCodPaciente`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of bitcitas
-- ----------------------------

-- ----------------------------
-- Table structure for bitcitashistorial
-- ----------------------------
DROP TABLE IF EXISTS `bitcitashistorial`;
CREATE TABLE `bitcitashistorial`  (
  `eCodHistorial` int(11) NOT NULL AUTO_INCREMENT,
  `eCodCita` int(11) NULL DEFAULT NULL,
  `fhCambio` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `tAccion` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `tComentario` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  PRIMARY KEY (`eCodHistorial`) USING BTREE,
  INDEX `fk_bitcitashistorial_cita`(`eCodCita`) USING BTREE,
  CONSTRAINT `fk_bitcitashistorial_cita` FOREIGN KEY (`eCodCita`) REFERENCES `bitcitas` (`eCodCita`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of bitcitashistorial
-- ----------------------------

-- ----------------------------
-- Table structure for catespecialidades
-- ----------------------------
DROP TABLE IF EXISTS `catespecialidades`;
CREATE TABLE `catespecialidades`  (
  `eCodEspecialidad` int(11) NOT NULL AUTO_INCREMENT,
  `tNombre` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `tDescripcion` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  PRIMARY KEY (`eCodEspecialidad`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of catespecialidades
-- ----------------------------

-- ----------------------------
-- Table structure for catestadoscita
-- ----------------------------
DROP TABLE IF EXISTS `catestadoscita`;
CREATE TABLE `catestadoscita`  (
  `eCodEstadoCita` int(11) NOT NULL AUTO_INCREMENT,
  `tNombre` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `tDescripcion` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  PRIMARY KEY (`eCodEstadoCita`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of catestadoscita
-- ----------------------------

-- ----------------------------
-- Table structure for catmedicos
-- ----------------------------
DROP TABLE IF EXISTS `catmedicos`;
CREATE TABLE `catmedicos`  (
  `eCodMedico` int(11) NOT NULL AUTO_INCREMENT,
  `tNombre` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `tApellidoPaterno` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `tApellidoMaterno` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `eCodEspecialidad` int(11) NULL DEFAULT NULL,
  `tTelefono` varchar(15) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `bActivo` tinyint(1) NULL DEFAULT 1,
  PRIMARY KEY (`eCodMedico`) USING BTREE,
  INDEX `fk_catmedicos_especialidades`(`eCodEspecialidad`) USING BTREE,
  CONSTRAINT `fk_catmedicos_especialidades` FOREIGN KEY (`eCodEspecialidad`) REFERENCES `catespecialidades` (`eCodEspecialidad`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of catmedicos
-- ----------------------------

-- ----------------------------
-- Table structure for catpacientes
-- ----------------------------
DROP TABLE IF EXISTS `catpacientes`;
CREATE TABLE `catpacientes`  (
  `eCodPaciente` int(11) NOT NULL AUTO_INCREMENT,
  `tNombre` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `tApellidoPaterno` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `tApellidoMaterno` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `fhNacimiento` date NULL DEFAULT NULL,
  `tTelefono` varchar(15) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `tCorreo` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `bActivo` tinyint(1) NULL DEFAULT 1,
  PRIMARY KEY (`eCodPaciente`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of catpacientes
-- ----------------------------

-- ----------------------------
-- Table structure for relmedicoshorarios
-- ----------------------------
DROP TABLE IF EXISTS `relmedicoshorarios`;
CREATE TABLE `relmedicoshorarios`  (
  `eCodRelacion` int(11) NOT NULL AUTO_INCREMENT,
  `eCodMedico` int(11) NULL DEFAULT NULL,
  `tDiaSemana` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `tmHoraInicio` time NULL DEFAULT NULL,
  `tmHoraFin` time NULL DEFAULT NULL,
  PRIMARY KEY (`eCodRelacion`) USING BTREE,
  INDEX `fk_relmedicoshorarios_medicos`(`eCodMedico`) USING BTREE,
  CONSTRAINT `fk_relmedicoshorarios_medicos` FOREIGN KEY (`eCodMedico`) REFERENCES `catmedicos` (`eCodMedico`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of relmedicoshorarios
-- ----------------------------

-- ----------------------------
-- Table structure for sisusuarios
-- ----------------------------
DROP TABLE IF EXISTS `sisusuarios`;
CREATE TABLE `sisusuarios`  (
  `eCodUsuario` int(11) NOT NULL AUTO_INCREMENT,
  `tUsuario` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `tContrasena` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `tRol` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `bActivo` tinyint(1) NULL DEFAULT 1,
  PRIMARY KEY (`eCodUsuario`) USING BTREE,
  UNIQUE INDEX `tUsuario`(`tUsuario`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of sisusuarios
-- ----------------------------

-- ----------------------------
-- Procedure structure for stpConsultarCitas
-- ----------------------------
DROP PROCEDURE IF EXISTS `stpConsultarCitas`;
delimiter ;;
CREATE PROCEDURE `stpConsultarCitas`(IN peCodPaciente INT,
  IN peCodMedico   INT,
  IN pFechaInicio  DATE,
  IN pFechaFin     DATE)
BEGIN
  SELECT
    c.eCodCita,
    p.eCodPaciente,
    CONCAT(p.tNombre, ' ', p.tApellidoPaterno) AS tPaciente,
    m.eCodMedico,
    CONCAT(m.tNombre, ' ', m.tApellidoPaterno) AS tMedico,
    e.tNombre AS tEstado,
    c.fhCita,
    c.tMotivo
  FROM BitCitas c
  LEFT JOIN CatPacientes p ON c.eCodPaciente = p.eCodPaciente
  LEFT JOIN CatMedicos m   ON c.eCodMedico  = m.eCodMedico
  LEFT JOIN CatEstadosCita e ON c.eCodEstadoCita = e.eCodEstadoCita
  WHERE c.bActiva = TRUE
    AND (peCodPaciente IS NULL OR c.eCodPaciente = peCodPaciente)
    AND (peCodMedico IS NULL   OR c.eCodMedico = peCodMedico)
    AND (
      (pFechaInicio IS NULL AND pFechaFin IS NULL)
      OR (pFechaInicio IS NULL AND DATE(c.fhCita) <= pFechaFin)
      OR (pFechaFin IS NULL   AND DATE(c.fhCita) >= pFechaInicio)
      OR (DATE(c.fhCita) BETWEEN pFechaInicio AND pFechaFin)
    )
  ORDER BY c.fhCita DESC;
END
;;
delimiter ;

-- ----------------------------
-- Procedure structure for stpInsertarCita
-- ----------------------------
DROP PROCEDURE IF EXISTS `stpInsertarCita`;
delimiter ;;
CREATE PROCEDURE `stpInsertarCita`(IN peCodPaciente INT,
  IN peCodMedico   INT,
  IN pFecha        DATETIME,
  IN pMotivo       VARCHAR(255))
BEGIN
  INSERT INTO BitCitas (eCodPaciente, eCodMedico, fhCita, tMotivo, bActiva)
  VALUES (peCodPaciente, peCodMedico, pFecha, pMotivo, TRUE);
END
;;
delimiter ;

SET FOREIGN_KEY_CHECKS = 1;
