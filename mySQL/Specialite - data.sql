-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : jeu. 17 déc. 2026 à 13:37
-- Version du serveur : 5.5.61-38.13-log
-- Version de PHP : 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ecn`
--

--
-- Déchargement des données de la table `Specialite`
--

INSERT INTO `Specialite` (`CodeSpecialite`, `Specialite`, `Benefice`, `Type`, `Nature`, `Lieu`, `DureeInternat`, `Groupe`) VALUES
('ACP', 'Anatomie et cytologie pathologiques', 203895, 'medecine', 'transversale', 'ville', 5, 'investigation-1'),
('ALL', 'Allergologie', 89130, 'medecine', 'transversale', 'ville', 4, 'transversales'),
('ARE', 'Anesthésie-réanimation', 215912, 'medecine', 'transversale', 'hopital', 5, 'aigu'),
('BM', 'Biologie médicale', 99599, 'medecine', 'transversale', 'ville', 4, 'investigation-2'),
('CMF', 'Chirurgie maxillo-faciale', 195329, 'chirurgie', 'chirurgicale', 'hopital', 6, 'chirurgie-1'),
('COR', 'Chirurgie orale', 195329, 'chirurgie', 'chirurgicale', 'hopital', 4, 'chirurgie-1'),
('COT', 'Chirurgie orthopédique et traumatologique', 195329, 'chirurgie', 'chirurgicale', 'hopital', 6, 'chirurgie-2'),
('CPD', 'Chirurgie pédiatrique', 195329, 'chirurgie', 'chirurgicale', 'hopital', 6, 'chirurgie-2'),
('CPR', 'Chirurgie plastique, reconstructrice et esthétique', 195329, 'chirurgie', 'chirurgicale', 'hopital', 6, 'chirurgie-1'),
('CTC', 'Chirurgie thoracique et cardiovasculaire', 195329, 'chirurgie', 'chirurgicale', 'hopital', 6, 'chirurgie-2'),
('CVA', 'Chirurgie vasculaire', 195329, 'chirurgie', 'chirurgicale', 'hopital', 6, 'chirurgie-2'),
('CVD', 'Chirurgie viscérale et digestive', 195329, 'chirurgie', 'chirurgicale', 'hopital', 6, 'chirurgie-2'),
('DVE', 'Dermatologie et vénéréologie', 107139, 'medecine', 'organe', 'ville', 4, 'transversales'),
('EDN', 'Endocrinologie-diabétologie-nutrition', 81252, 'medecine', 'organe', 'ville', 4, 'endocrino-gyneco'),
('GEN', 'Génétique médicale', 91124, 'medecine', 'transversale', 'hopital', 4, 'investigation-2'),
('GER', 'Gériatrie', 83814, 'medecine', 'transversale', 'ville', 4, 'transversales'),
('GYM', 'Gynécologie médicale', 82283, 'medecine', 'organe', 'ville', 4, 'endocrino-gyneco'),
('GYO', 'Gynécologie obstétrique', 128973, 'mixte', 'chirurgicale', 'ville', 6, 'chirurgie-2'),
('HEM', 'Hématologie', 99392, 'medecine', 'transversale', 'hopital', 5, 'hemato-onco-hge'),
('HGE', 'Hépato-gastro-entérologie', 157190, 'medecine', 'organe', 'ville', 5, 'hemato-onco-hge'),
('MCA', 'Médecine cardiovasculaire', 170766, 'medecine', 'organe', 'ville', 5, 'cardio-pneumo-nephro'),
('MGE', 'Médecine générale', 97099, 'medecine', 'transversale', 'ville', 4, 'medecine-generale'),
('MII', 'Médecine interne et immunologie clinique', 88319, 'medecine', 'transversale', 'hopital', 5, 'transversales'),
('MIR', 'Médecine intensive-réanimation', NULL, 'medecine', 'transversale', 'hopital', 5, 'aigu'),
('MIT', 'Maladies infectieuses et tropicales', 86301, 'medecine', 'transversale', 'hopital', 5, 'transversales'),
('MLE', 'Médecine légale et expertises médicales', 99571, 'medecine', 'transversale', 'hopital', 4, 'sante-publique'),
('MPR', 'Médecine physique et de réadaptation', 93607, 'medecine', 'transversale', 'hopital', 4, 'psy-neuro-mpr'),
('MTR', 'Médecine et santé au travail', NULL, 'medecine', 'transversale', 'autre', 4, 'sante-publique'),
('MVA', 'Médecine vasculaire', 142895, 'medecine', 'organe', 'ville', 4, 'cardio-pneumo-nephro'),
('MUR', 'Médecine d’urgence', 73782, 'medecine', 'transversale', 'hopital', 4, 'aigu'),
('NCU', 'Neurochirurgie', 195329, 'chirurgie', 'chirurgicale', 'hopital', 6, 'chirurgie-1'),
('NEP', 'Néphrologie', 168205, 'medecine', 'organe', 'hopital', 4, 'cardio-pneumo-nephro'),
('NEU', 'Neurologie', 121658, 'medecine', 'organe', 'ville', 4, 'psy-neuro-mpr'),
('NUC', 'Médecine nucléaire', 241751, 'medecine', 'transversale', 'hopital', 4, 'investigation-1'),
('ONC', 'Oncologie', 405887, 'medecine', 'transversale', 'ville', 5, 'hemato-onco-hge'),
('OPH', 'Ophtalmologie', 210776, 'mixte', 'chirurgicale', 'ville', 6, 'chirurgie-1'),
('ORL', 'Oto-rhino-laryngologie - chirurgie cervico-faciale', 142093, 'mixte', 'chirurgicale', 'ville', 6, 'chirurgie-1'),
('PED', 'Pédiatrie', 90202, 'medecine', 'transversale', 'ville', 5, 'pediatrie'),
('PNE', 'Pneumologie', 134703, 'medecine', 'organe', 'ville', 5, 'cardio-pneumo-nephro'),
('PSY', 'Psychiatrie', 94524, 'medecine', 'transversale', 'ville', 4, 'psy-neuro-mpr'),
('RAI', 'Radiologie et imagerie médicale', 194605, 'medecine', 'transversale', 'ville', 5, 'investigation-1'),
('RHU', 'Rhumatologie', 96075, 'medecine', 'organe', 'ville', 4, 'transversales'),
('SPU', 'Santé publique', 86257, 'medecine', 'transversale', 'autre', 4, 'sante-publique'),
('URO', 'Urologie', 134564, 'mixte', 'chirurgicale', 'ville', 6, 'chirurgie-2');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
