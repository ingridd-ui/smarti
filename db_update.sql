ALTER TABLE `dbs_inscription` ADD `idEtudiantprovisoir` INT NULL DEFAULT NULL AFTER `idSpecialite`;
ALTER TABLE `dbs_etudiant` ADD `ine` VARCHAR(32) NULL DEFAULT NULL AFTER `matricule`;
