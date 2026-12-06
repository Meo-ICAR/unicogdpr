/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `event` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `attribute_changes` json DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `audit_checklist_evaluations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_checklist_evaluations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `audit_id` bigint unsigned NOT NULL,
  `audit_checklist_item_id` bigint unsigned NOT NULL COMMENT 'Riferimento debole a audit_checklist_items (connessione di default)',
  `external_processor_id` bigint unsigned DEFAULT NULL COMMENT 'Riferimento debole a external_processors (connessione di default)',
  `internal_documentation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Documentazione interna/policy disponibile (Titolare/Responsabile)',
  `vendor_evidence_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Evidenza caso specifico / sub-fornitore',
  `gap_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'da_verificare' COMMENT 'Enum App\\Enums\\AuditChecklistGapStatus',
  `gap_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_vendor_scope` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'true se il gap è attribuibile al sub-fornitore/vendor',
  `is_optional` tinyint(1) NOT NULL DEFAULT '0',
  `verified_at` date DEFAULT NULL,
  `next_review_at` date DEFAULT NULL,
  `verified_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `audit_checklist_eval_unique` (`audit_id`,`audit_checklist_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `audit_checklist_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_checklist_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Enum App\\Enums\\AuditChecklistCategory',
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `responsible_role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ruolo aziendale di pertinenza (es. DPO, IT/Security) — libero, allineato ai nomi di EmployeeType',
  `review_frequency_months` smallint unsigned DEFAULT NULL COMMENT 'Cadenza di riverifica periodica, in mesi',
  `is_mandatory` tinyint(1) NOT NULL DEFAULT '1',
  `is_optional` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_checklist_items_category_sort_order_index` (`category`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `audit_findings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_findings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `audit_id` bigint unsigned NOT NULL,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `severity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'minor',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `requires_investigation` tinyint(1) NOT NULL DEFAULT '0',
  `investigation_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `investigation_deadline` date DEFAULT NULL,
  `requires_corrective_action` tinyint(1) NOT NULL DEFAULT '1',
  `corrective_action_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `remediation_id` bigint unsigned DEFAULT NULL,
  `corrective_action_deadline` date DEFAULT NULL,
  `resolved_at` date DEFAULT NULL,
  `resolution_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_findings_audit_id_foreign` (`audit_id`),
  KEY `audit_findings_company_id_foreign` (`company_id`),
  KEY `audit_findings_severity_index` (`severity`),
  KEY `audit_findings_status_index` (`status`),
  KEY `audit_findings_remediation_id_index` (`remediation_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro dei rilievi (anomalie/non conformità) emersi durante gli audit';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `event` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tipo di operazione (created, updated, deleted, viewed)',
  `auditable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_id` bigint unsigned NOT NULL,
  `old_values` json DEFAULT NULL COMMENT 'Stato precedente dei dati prima dell''azione',
  `new_values` json DEFAULT NULL COMMENT 'Nuovo stato memorizzato dei dati',
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Indirizzo IP della richiesta HTTP',
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'User Agent del browser dell''utente',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Data e ora esatta dell''operazione',
  PRIMARY KEY (`id`),
  KEY `audit_logs_company_id_foreign` (`company_id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  CONSTRAINT `audit_logs_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro immutabile delle operazioni (Accountability ex Art. 5.2 GDPR)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `audits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Nome audit',
  `auditable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditor_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome dell''ispettore o dell''auditor esterno/interno',
  `organization_id` bigint unsigned DEFAULT NULL,
  `scheduled_at` date DEFAULT NULL COMMENT 'Data pianificata',
  `executed_at` date DEFAULT NULL COMMENT 'Data di esecuzione effettiva',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planned' COMMENT 'Stato: planned, in_progress, completed, cancelled',
  `protocol_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero di protocollo ufficiale (es. OAM)',
  `drive_folder_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID della cartella Google Drive con la documentazione di questo audit (es. /ECOM/AUDIT)',
  `origin_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'internal' COMMENT 'internal o external_incoming',
  `execution_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'documentale' COMMENT 'Metodo: documentale, in_loco, intervista',
  `scope` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Ambito oggettivo del controllo',
  `outcome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Esito: Passato, Con Rilievi, Fallito',
  `severity` enum('Alto','Medio','Basso') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Severita rilievo',
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Sintesi dei risultati',
  `auditor_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Note riservate dell''auditor',
  `remediation_plan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Piano di rimedio richiesto',
  `followup_date` date DEFAULT NULL COMMENT 'Data di verifica dei rimedi',
  `followup_checked` date DEFAULT NULL,
  `followup_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `rilievi_codes` json DEFAULT NULL COMMENT 'Codici rilievi',
  `collaboratore` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tipologia collaboratore',
  PRIMARY KEY (`id`),
  UNIQUE KEY `audits_protocol_number_unique` (`protocol_number`),
  KEY `audits_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  KEY `audits_company_id_index` (`company_id`),
  KEY `audits_organization_id_index` (`organization_id`),
  KEY `audits_scheduled_at_index` (`scheduled_at`),
  KEY `audits_executed_at_index` (`executed_at`),
  KEY `audits_status_index` (`status`),
  KEY `audits_origin_type_index` (`origin_type`),
  KEY `audits_outcome_index` (`outcome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro dei controlli (audit) eseguiti sui collaboratori/impiegati, richiesti da enti interni o esterni.';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID autoincrementale univoco della filiale',
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '45d36df8-369f-40ce-b4fd-b5907c342fe9' COMMENT 'ID della company principale (FK su companies)',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome della filiale (es. Sede Milano, Ufficio Roma)',
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Via/Piazza della sede',
  `street_number` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero civico della sede',
  `city` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Città della sede',
  `zip_code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'CAP della sede',
  `province` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Provincia della sede (nome esteso)',
  `region` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Regione della sede',
  `branchable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `branchable_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_main_office` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Indica se è la Sede Legale/Operativa principale (1 = Sì, 0 = No)',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `manager_first_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome del responsabile della filiale',
  `manager_last_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Cognome del responsabile della filiale',
  `manager_tax_code` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice Fiscale del responsabile della filiale',
  `founded_at` date DEFAULT NULL COMMENT 'Data apertura della filiale',
  `dismissed_at` date DEFAULT NULL COMMENT 'Data chiusura della filiale',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL COMMENT 'Data di Referenza per eliminazione logica',
  PRIMARY KEY (`id`),
  KEY `branches_branchable_type_branchable_id_index` (`branchable_type`,`branchable_id`),
  KEY `branches_branchable_index` (`branchable_type`,`branchable_id`),
  KEY `branches_company_id_foreign` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Filiali o sedi collegate alle aziende o polimorficamente ad altri modelli (Hotel, Call Center, ecc.)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `checklist_eval_processing_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `checklist_eval_processing_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `audit_checklist_evaluation_id` bigint unsigned NOT NULL COMMENT 'Riferimento debole a audit_checklist_evaluations (connessione mysql_unicooam)',
  `processing_activity_id` bigint unsigned NOT NULL,
  `paragraph` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Paragrafo/sezione del documento citato pertinente per questo trattamento',
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `checklist_eval_pa_unique` (`audit_checklist_evaluation_id`,`processing_activity_id`),
  KEY `checklist_eval_pa_activity_fk` (`processing_activity_id`),
  CONSTRAINT `checklist_eval_pa_activity_fk` FOREIGN KEY (`processing_activity_id`) REFERENCES `processing_activities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `client_controller_employee`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `client_controller_employee` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_controller_id` bigint unsigned NOT NULL,
  `employee_id` bigint unsigned NOT NULL,
  `status` enum('pending','approved','revoked') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `nda_signed` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'L''operatore ha firmato l''NDA per questo cliente?',
  `approved_at` date DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `client_employee_unique` (`client_controller_id`,`employee_id`),
  KEY `client_controller_employee_employee_id_foreign` (`employee_id`),
  CONSTRAINT `client_controller_employee_client_controller_id_foreign` FOREIGN KEY (`client_controller_id`) REFERENCES `client_controllers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_controller_employee_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `client_controllers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `client_controllers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `vat_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pec` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dpo_contact` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agreement_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `agreement_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `source_system` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `client_controllers_source_unique` (`source_system`,`source_id`),
  KEY `client_controllers_company_id_foreign` (`company_id`),
  CONSTRAINT `client_controllers_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `client_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `client_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome tipologia (es. B2B, B2C, PA, Prospect)',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione dettagliata della categoria',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tipologie e categorie dei clienti o interessati';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clientis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clientis` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ID univoco del cliente/banca',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `piva` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stipulated_at` date DEFAULT NULL COMMENT 'Data stipula contratto convenzione',
  `abi` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Abi per banche o numero RUI ISVASS',
  `abi_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome ufficiale banca',
  `dismissed_at` date DEFAULT NULL COMMENT 'Data cessazione rapporto convenzione',
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Banca / Assicurazione / Utility',
  `oam` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice di iscrizione OAM',
  `oam_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Denominazione OAM',
  `oam_at` date DEFAULT NULL COMMENT 'Data iscrizione OAM',
  `numero_iscrizione_rui` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero iscrizione OAM',
  `ivass` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice di iscrizione IVASS',
  `ivass_at` date DEFAULT NULL COMMENT 'Data iscrizione IVASS',
  `ivass_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Denominazione OAM',
  `ivass_section` enum('A','B','C','D','E') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Sezione IVASS',
  `mandate_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero di protocollo o identificativo del contratto di mandato',
  `start_date` date DEFAULT NULL COMMENT 'Data di decorrenza del mandato',
  `end_date` date DEFAULT NULL COMMENT 'Data di scadenza (NULL se a tempo indeterminato)',
  `is_exclusive` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Indica se il mandato prevede l''esclusiva per quella categoria',
  `status` enum('ATTIVO','SCADUTO','RECEDUTO','SOSPESO') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ATTIVO' COMMENT 'Stato operativo del mandato',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Note su provvigioni particolari o patti specifici',
  `principal_type` enum('--','banca','broker','captive','assicurazione') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'banca' COMMENT 'Tipologia del mandante',
  `submission_type` enum('--','accesso portale','inoltro','entrambi') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'accesso portale' COMMENT 'Modalità inoltro pratiche',
  `cf` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice fiscale',
  `website` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_reported` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Accordi di segnalazione',
  `privacy_contact_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email contatto privacy',
  `dpo_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email DPO',
  `coge` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice contabile COGE',
  `codice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regione` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `citta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '5c044917-15b3-4471-90c9-38061fcca754' COMMENT 'ID dell''azienda di riferimento',
  `customertype_id` bigint unsigned DEFAULT NULL COMMENT 'Riferimento al tipo di cliente (chiave esterna)',
  `is_active` tinyint unsigned DEFAULT '1',
  `is_dummy` tinyint(1) NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL COMMENT 'Timestamp di cancellazione (soft delete)',
  `created_at` timestamp NULL DEFAULT NULL COMMENT 'Timestamp di creazione del record',
  `updated_at` timestamp NULL DEFAULT NULL COMMENT 'Timestamp di ultimo aggiornamento',
  PRIMARY KEY (`id`),
  KEY `clientis_customertype_id_foreign` (`customertype_id`),
  KEY `clientis_company_id_index` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Anagrafica Banche ed Istituti Finanziari (Clienti del mediatore)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_type_id` bigint unsigned DEFAULT NULL,
  `subject_type` enum('person','company') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'person' COMMENT 'Distinzione Persona Fisica o Giuridica',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ragione Sociale o Nome Completo',
  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome (se persona fisica)',
  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Cognome (se persona fisica)',
  `tax_code` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice Fiscale',
  `vat_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Partita IVA',
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email di contatto',
  `pec` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Indirizzo PEC',
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Telefono di contatto',
  `sdi_code` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice Univoco SDI per fatturazione',
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Indirizzo sede legale/residenza',
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Città',
  `zip_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice Avviamento Postale',
  `country` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IT' COMMENT 'Codice ISO del Paese (es. IT)',
  `anonymized_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `source_system` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clients_source_unique` (`source_system`,`source_id`),
  KEY `clients_company_id_foreign` (`company_id`),
  KEY `clients_client_type_id_foreign` (`client_type_id`),
  CONSTRAINT `clients_client_type_id_foreign` FOREIGN KEY (`client_type_id`) REFERENCES `client_types` (`id`) ON DELETE SET NULL,
  CONSTRAINT `clients_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Anagrafica clienti e soggetti interessati dal trattamento dati';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `companies` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'UUID univoco del tenant/azienda',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ragione sociale o nome dell''azienda',
  `drive_folder_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID della cartella Google Drive dedicata a questa company (contiene TRATTAMENTI/STARTUP/WEB/IT/DIPENDENTI/FORNITORI/MANDATARIE)',
  `microsoft_tenant_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tenant Microsoft 365 che ospita le caselle (GUID o dominio)',
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `property_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email aziendale amministrazione',
  `property_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Titolare aziendale amministrazione',
  `vat_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Partita IVA',
  `tax_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice Fiscale',
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Indirizzo della sede legale',
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Recapito telefonico aziendale',
  `startup_cost` decimal(10,2) DEFAULT NULL,
  `advance_percentage` decimal(5,2) DEFAULT NULL,
  `balance_percentage` decimal(5,2) DEFAULT NULL,
  `monthly_cost` decimal(10,2) DEFAULT NULL,
  `billing_frequency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_start_date` date DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `email_it` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email aziendale IT',
  `it_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Referente IT aziendale',
  `referee` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Referente aziendale amministrazione',
  `email_referee` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email aziendale amministrazione',
  `holding_id` int DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email DPO ordinaria',
  `imap_host` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Host IMAP email ordinaria (es. imap.gmail.com)',
  `imap_port` int NOT NULL DEFAULT '993' COMMENT 'Porta IMAP email ordinaria',
  `imap_encryption` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ssl' COMMENT 'Crittografia IMAP email ordinaria (ssl/tls)',
  `imap_username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Username/Email ordinaria',
  `imap_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Password/App Password IMAP email ordinaria',
  `imap_is_active` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Abilita lettura automatica email ordinaria',
  `pec` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Indirizzo PEC ufficiale',
  `pec_imap_host` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Host IMAP PEC (es. imap.pec.aruba.it)',
  `pec_imap_port` int NOT NULL DEFAULT '993' COMMENT 'Porta IMAP PEC',
  `pec_imap_encryption` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ssl' COMMENT 'Crittografia IMAP PEC (ssl/tls)',
  `pec_imap_username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Username/Indirizzo PEC',
  `pec_imap_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Password IMAP PEC',
  `pec_imap_is_active` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Abilita lettura automatica PEC',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Anagrafica delle aziende e tenant gestiti nella piattaforma';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ID di collegamento alla tabella companies (formato UUID/Char)',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome o descrizione descrittiva dell''ispezione',
  `funzione` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Funzione aziendale',
  `is_external` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Figura esterna',
  `dal` date DEFAULT NULL COMMENT 'Data di inizio del periodo di ispezione',
  `al` date DEFAULT NULL COMMENT 'Data di fine del periodo di ispezione',
  `execution_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Metodo di esecuzione: tramite documenti, non specificato o sul posto',
  `expertName` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome e cognome dell''incaricato che esegue il controllo',
  `n` int DEFAULT NULL COMMENT 'Numero identificativo interno o contatore progressivo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_ispections_company_id_foreign` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Funzioni aziendali e Audit previsti nel periodo';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user' COMMENT 'Ruolo operativo nell''azienda (admin, user, auditor)',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_user_company_id_foreign` (`company_id`),
  KEY `company_user_user_id_foreign` (`user_id`),
  CONSTRAINT `company_user_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `company_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabella pivot per l''associazione multi-tenant tra utenti ed aziende';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `complaint_registry`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_registry` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Logical FK: db_bpm.companies',
  `protocol_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Protocollo interno univoco',
  `data_subject_request_id` bigint unsigned DEFAULT NULL COMMENT 'Riferimento debole a data_subject_requests (connessione di default) — DSAR "master" del fascicolo',
  `event_sequence` int unsigned DEFAULT NULL COMMENT 'N. progressivo evento nella cronologia del protocollo',
  `event_at` datetime DEFAULT NULL COMMENT 'Data/ora puntuale dell''evento di cronologia',
  `event_phase` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Fase/tipo evento (es. PEC reclamo, sollecito, riscontro)',
  `mandating_company` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Società mandataria/Titolare coinvolta nell''evento',
  `master_agency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Agenzia master/responsabile coinvolta nell''evento',
  `sub_supplier` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Sub-fornitore/call center coinvolto nell''evento',
  `caller_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numerazione/Caller ID contestato',
  `agcom_roc_compliance` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Stato di conformità AGCOM/ROC della numerazione',
  `received_at` date DEFAULT NULL COMMENT 'Data ufficiale di ricezione',
  `reception_channel` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Enum: pec, raccomandata, email, brevi_manu',
  `event_channel_label` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Etichetta canale evento per la Scheda PDF (es. "PEC", "Email Interna")',
  `event_direction` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Direzione evento: Inbound / Outbound',
  `event_counterparty` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Controparte testuale evento (es. "D''Ippolito → ECOM / PALK")',
  `receiving_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'La casella aziendale che ha ricevuto la notifica',
  `complainant_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `complainant_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `complainant_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome se il reclamante non è censito a DB',
  `complainant_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Contatto del reclamante',
  `complainant_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Recapito telefonico del reclamante',
  `complainant_fiscal_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice fiscale del reclamante',
  `macro_category` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Enum: financial, privacy, insurance, operational',
  `category` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Enum: delay, behavior, fraud, gdpr_access, gdpr_erasure',
  `subject_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agent_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Collaboratore/Agente della rete coinvolto',
  `bank_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Banca Mandante / Ente Erogante coinvolto',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Testo principale del reclamo',
  `operational_action` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Azione tecnico-operativa intrapresa per l''evento',
  `dnc_blacklist_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Stato blacklist DNC / hash di riferimento',
  `financial_impact` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Eventuale richiesta danni o rimborso in EUR',
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'open' COMMENT 'Enum: open, investigating, accepted, rejected, escalated',
  `deadline_at` date DEFAULT NULL COMMENT 'Scadenza legale (es. 60gg per bancari, 30gg per GDPR)',
  `sla_deadline_note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nota testuale su scadenza SLA/termine legale',
  `log_freeze_retention` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Note su retention e log freeze applicati',
  `evidence_attachment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome file evidenza/allegato dell''evento',
  `phase_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Stato pratica testuale della fase (distinto dall''enum status)',
  `is_extended` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Se i termini sono stati estesi legalmente',
  `resolved_at` timestamp NULL DEFAULT NULL,
  `resolution_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Esito dell''istruttoria e motivazioni',
  `escalated_to` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Se rigettato, eventuale ricorso a: abf, oam, ivass, garante',
  `assigned_to` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Incaricato/DPO responsabile dell''evento',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `complaint_registry_protocol_number_event_sequence_unique` (`protocol_number`,`event_sequence`),
  KEY `complaint_registry_complainant_type_complainant_id_index` (`complainant_type`,`complainant_id`),
  KEY `complaint_registry_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  KEY `complaint_registry_company_id_status_index` (`company_id`,`status`),
  KEY `complaint_registry_deadline_at_index` (`deadline_at`),
  KEY `complaint_registry_macro_category_category_index` (`macro_category`,`category`),
  KEY `complaint_registry_protocol_number_index` (`protocol_number`),
  KEY `complaint_registry_data_subject_request_id_index` (`data_subject_request_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro ufficiale Reclami e Segnalazioni (OAM, IVASS, Privacy)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaints` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Logical FK: db_bpm.companies',
  `complaintable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `complaintable_id` bigint unsigned NOT NULL,
  `received_at` date NOT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Enum: ricevuto, in_lavorazione, accolto, respinto',
  `resolved_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaints_complaintable_type_complaintable_id_index` (`complaintable_type`,`complaintable_id`),
  KEY `complaints_status_index` (`status`),
  KEY `complaints_received_at_index` (`received_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro delle segnalazioni e reclami ricevuti';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `consent_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `consent_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `consentable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consentable_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Indirizzo IP rilevato al momento del consenso',
  `origin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Origine o Form di acquisizione (es. Checkout, WebForm)',
  `marketing_consent` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Consenso per finalità di marketing',
  `third_party_transfer_consent` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Consenso alla cessione dei dati a terzi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `consent_logs_company_id_foreign` (`company_id`),
  KEY `consent_logs_consentable_type_consentable_id_index` (`consentable_type`,`consentable_id`),
  CONSTRAINT `consent_logs_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro delle evidenze e tracciamento dei consensi privacy';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `data_breaches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `data_breaches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reporter_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome e cognome di chi segnala l''incidente',
  `reporter_role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ruolo/azienda del segnalante (es. Dipendente Palk / Operatore esterno)',
  `reporter_contact` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Recapito telefonico/e-mail del segnalante',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Titolo identificativo dell''incidente',
  `discovered_at` timestamp NULL DEFAULT NULL COMMENT 'Data e ora di rilevamento della violazione',
  `occurred_at` timestamp NULL DEFAULT NULL COMMENT 'Data e ora stimata dell''evento',
  `affected_system` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Luogo o sistema coinvolto (es. Sidial, Mail, Smartphone)',
  `involved_mandate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Mandataria coinvolta (es. ECOM, Palk, Altro)',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione dettagliata dell''incidente',
  `nature_of_breach` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Natura del breach (Riservatezza, Integrità, Disponibilità)',
  `approximate_records_count` int DEFAULT NULL COMMENT 'Numero stimato di record coinvolti',
  `severity` enum('low','medium','high') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium' COMMENT 'Livello di gravità stimato',
  `status` enum('investigating','contained','resolved','notified') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'investigating' COMMENT 'Stato di gestione dell''incidente',
  `affected_data_categories` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Categorie di dati personali coinvolti',
  `affected_individuals` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Categorie di interessati impattati',
  `root_cause` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Causa primaria individuata',
  `corrective_actions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Azioni correttive immediate applicate',
  `preventive_measures` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Misure adottate per prevenire il ricadere',
  `is_notifiable_to_authority` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Obbligo di notifica al Garante entro 72 ore',
  `authority_notified_at` timestamp NULL DEFAULT NULL COMMENT 'Data/ora di avvenuta notifica al Garante',
  `is_notifiable_to_subjects` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Obbligo di comunicazione agli interessati',
  `subjects_notified_at` timestamp NULL DEFAULT NULL COMMENT 'Data/ora di avvenuta comunicazione agli interessati',
  `mitigation_actions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Misure per mitigare gli effetti dannosi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `data_breaches_company_id_foreign` (`company_id`),
  CONSTRAINT `data_breaches_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro dei data breach e violazioni di sicurezza (Art. 33-34 GDPR)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `data_subject_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `data_subject_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `protocol_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'N. protocollo del fascicolo collegato (es. complaint_registry.protocol_number)',
  `registrable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registrable_id` bigint unsigned DEFAULT NULL,
  `requester_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome e cognome del richiedente',
  `requester_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email del richiedente',
  `requester_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Telefono del richiedente',
  `request_type` enum('access','rectification','erasure','restriction','portability','objection','withdraw_consent','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tipologia di diritto esercitato',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'received' COMMENT 'Stato richiesta, enum App\\Enums\\DsarStatus',
  `received_at` date NOT NULL COMMENT 'Data di ricezione dell''istanza',
  `deadline_at` date NOT NULL COMMENT 'Scadenza di legge (30 giorni)',
  `extended_until` date DEFAULT NULL COMMENT 'Data eventuale proroga (+60 giorni Art. 12.3)',
  `completed_at` date DEFAULT NULL COMMENT 'Data di chiusura dell''istanza',
  `request_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Dettaglio della richiesta inoltrata',
  `response_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Sintesi del riscontro fornito all''interessato',
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Motivazione formale in caso di diniego',
  `identity_verified` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Conferma di avvenuta verifica dell''identità',
  `identity_verification_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Metodo di riconoscimento utilizzato (es. documento ID)',
  `channel` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Canale di ricezione (PEC, Email, Cartaceo)',
  `source_message_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Message-Id dell''email di origine, per deduplica del fetch IMAP',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dsr_company_source_message_unique` (`company_id`,`source_message_id`),
  KEY `data_subject_requests_registrable_type_registrable_id_index` (`registrable_type`,`registrable_id`),
  KEY `data_subject_requests_protocol_number_index` (`protocol_number`),
  CONSTRAINT `data_subject_requests_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro delle richieste degli interessati per l''esercizio dei diritti (DSAR Art. 15-22 GDPR)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `document_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `document_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID intero autoincrementante',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome documento',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Descrizione aggiuntiva',
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice univoco mnemonico',
  `codegroup` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Raggruppa documenti simili',
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Slug univoco per URL',
  `regex_pattern` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Pattern di validazione',
  `priority` int NOT NULL DEFAULT '0' COMMENT 'Priorità di ordinamento',
  `phase` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Fase di processo',
  `is_person` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Documento inerente Persona',
  `is_company` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Documento inerente Azienda',
  `is_employee` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Richiesto ai dipendenti',
  `is_agent` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Richiesto agli agenti',
  `is_principal` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Richiesto alle mandanti',
  `is_client` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Richiesto ai clienti',
  `is_practice` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Legato a una pratica',
  `trigger_field` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Campo del modello da controllare',
  `is_signed` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Deve essere firmato',
  `is_monitored` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Scadenza monitorata nel tempo',
  `renewed_by_id` bigint unsigned DEFAULT NULL COMMENT 'ID del documento che lo rinnova',
  `document_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'URL pubblico o percorso del documento sul web/storage',
  `training_hours` int DEFAULT NULL COMMENT 'Ore di formazione richieste',
  `training_organization` enum('interna','OAM','IVASS','PRIVACY') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Formazione per organizzazione',
  `duration` int DEFAULT NULL COMMENT 'Valore della validità',
  `duration_unit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'days' COMMENT 'Unità di misura: hours, days, months, years',
  `nature` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'incoming' COMMENT 'Tipo flusso: incoming, template_fillable, compliance',
  `doctype` enum('modulo','informativa','procedura','template') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tipo documento: modulo, procedura, template',
  `cellposition` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Posizione della cella in cui si trova il documento',
  `emitted_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ente di rilascio predefinito',
  `is_sensible` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Contiene dati sensibili',
  `is_template` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Forniamo noi il template',
  `is_stored` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Richiede conservazione sostitutiva',
  `regex` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Pattern regex per classificazione',
  `is_endMonth` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Approssima data a fine mese',
  `is_AiAbstract` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Ask AI to make abstract',
  `is_AiCheck` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'AI conformity required',
  `AiPattern` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'How AI can detect document is of this type',
  `min_confidence` tinyint unsigned NOT NULL DEFAULT '70' COMMENT 'Soglia minima per suggerire il tipo',
  `allow_auto_verification` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Valida da solo se confidence alta',
  `notify_days_before` json DEFAULT NULL COMMENT 'Es. [30, 15, 5] giorni prima',
  `retention_years` tinyint unsigned DEFAULT NULL COMMENT 'GDPR retention policy (anni)',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `is_versioned` tinyint(1) DEFAULT '0' COMMENT 'Mantieni lo storico',
  `document_typable` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Alias del modello polimorfo a cui si applica il documento',
  `trigger_state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'filled, empty, equals',
  `trigger_value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Il valore specifico da controllare',
  `exclude_field` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Campo del modello da escludere se valorizzato',
  `exclude_state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'filled, empty, equals',
  `exclude_value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Il valore specifico da controllare',
  `expire_days_before` int DEFAULT NULL COMMENT 'Numero di giorni prima della scadenza per inviare la notifica',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Anagrafica delle tipologie documentali con regole di validazione, AI e GDPR';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documents` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'UUID v4 del documento',
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID Tenant proprietario',
  `documentable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `documentable_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_type_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Titolo logico o nome file del documento',
  `training_hours` int DEFAULT NULL COMMENT 'Ore di formazione richieste',
  `training_organization` enum('interna','OAM','IVASS','PRIVACY') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Formazione per organizzazione',
  `docnumber` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero protocollo o identificativo del documento',
  `spatie_collection` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default' COMMENT 'Nome della collection per Spatie Media Library',
  `document_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'URL pubblico o percorso del documento sul web/storage',
  `status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'uploaded' COMMENT 'Stato del file: uploaded, verified, rejected, expired',
  `last_sent_at` timestamp NULL DEFAULT NULL COMMENT 'Data e ora ultimo sollecito inviato',
  `reminders_count` int unsigned NOT NULL DEFAULT '0' COMMENT 'Numero totale di solleciti inviati',
  `sync_status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'local' COMMENT 'Stato sincronizzazione cloud: local, syncing, synced, failed',
  `source_app` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'local' COMMENT 'Applicazione di origine (es. local, sharepoint, google_drive)',
  `app_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID univoco del file nel sistema di terze parti',
  `app_drive_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID del Drive/Folder nel sistema di terze parti',
  `app_etag` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ETag per il controllo della versione in cloud',
  `extracted_text` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Testo grezzo estratto tramite OCR',
  `metadata` json DEFAULT NULL COMMENT 'Dati chiave estratti in formato JSON',
  `ai_abstract` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Riassunto testuale generato dall''Intelligenza Artificiale',
  `ai_confidence_score` tinyint unsigned DEFAULT NULL COMMENT 'Punteggio di affidabilita AI (0-100)',
  `is_monitored` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Scadenza monitorata nel tempo',
  `is_template` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Indica se è un modello vuoto fornito dall''azienda',
  `doctype` enum('modulo','informativa','procedura','template') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tipo documento: modulo, procedura, template',
  `cellposition` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Posizione della cella in cui si trova il documento',
  `is_signed` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Indica se il documento è stato firmato',
  `is_unique` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Se true, è l''unico documento ammesso in questa collection',
  `is_endMonth` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Approssima la scadenza all''ultimo giorno del mese',
  `emitted_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ente di rilascio',
  `emitted_at` date DEFAULT NULL COMMENT 'Data di emissione del documento',
  `expires_at` date DEFAULT NULL COMMENT 'Data di scadenza del documento',
  `delivered_at` timestamp NULL DEFAULT NULL COMMENT 'Data di consegna fisica o digitale',
  `signed_at` timestamp NULL DEFAULT NULL COMMENT 'Data e ora della firma',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione pubblica visibile all''utente',
  `internal_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Note interne visibili solo agli amministratori',
  `rejection_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Motivazione in caso di rifiuto del documento',
  `user_id` bigint unsigned DEFAULT NULL COMMENT 'FK Utente o Cliente intestatario',
  `renewed_by` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'FK Utente che ha aggiornato il documento',
  `uploaded_by` bigint unsigned DEFAULT NULL COMMENT 'FK Utente che ha eseguito l''upload',
  `verified_by` bigint unsigned DEFAULT NULL COMMENT 'FK Admin che ha verificato e approvato',
  `verified_at` timestamp NULL DEFAULT NULL COMMENT 'Data e ora di verifica',
  `created_by` bigint unsigned DEFAULT NULL COMMENT 'FK Utente creatore del record',
  `updated_by` bigint unsigned DEFAULT NULL COMMENT 'FK Utente che ha aggiornato il record',
  `deleted_by` bigint unsigned DEFAULT NULL COMMENT 'FK Utente che ha eliminato il record',
  `file_hash` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Hash SHA-256 del file per prevenire duplicati esatti',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `documents_documentable_type_documentable_id_index` (`documentable_type`,`documentable_id`),
  KEY `documents_document_type_id_foreign` (`document_type_id`),
  KEY `doc_documentable_index` (`documentable_type`,`documentable_id`),
  KEY `doc_company_id_index` (`company_id`),
  KEY `doc_expires_at_index` (`expires_at`),
  KEY `doc_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Archivio centralizzato dei documenti, allegati e file con supporto OCR e AI';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dpia_impacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dpia_impacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome dell''impatto (es. Danno reputazionale, Perdita finanziaria)',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Spiegazione delle conseguenze',
  `extra_value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Valore o parametro aggiuntivo di stima',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Catalogo delle tipologie di impatto potenziale sui diritti';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dpia_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dpia_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `dpia_id` bigint unsigned NOT NULL,
  `risk_source` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Origine o causa della minaccia',
  `dpia_risk_id` bigint unsigned DEFAULT NULL,
  `potential_impact` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Impatto potenziale sui diritti degli interessati',
  `dpia_impact_id` bigint unsigned DEFAULT NULL,
  `probability` int DEFAULT NULL COMMENT 'Stima della probabilità (1-5)',
  `severity` int DEFAULT NULL COMMENT 'Stima della gravità (1-5)',
  `inherent_risk_score` int DEFAULT NULL COMMENT 'Punteggio di rischio intrinseco calcolato',
  `privacy_security_id` bigint unsigned DEFAULT NULL,
  `residual_risk_score` int DEFAULT NULL COMMENT 'Punteggio di rischio residuo dopo la mitigazione',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dpia_items_dpia_id_foreign` (`dpia_id`),
  KEY `dpia_items_privacy_security_id_foreign` (`privacy_security_id`),
  KEY `dpia_items_dpia_risk_id_foreign` (`dpia_risk_id`),
  KEY `dpia_items_dpia_impact_id_foreign` (`dpia_impact_id`),
  CONSTRAINT `dpia_items_dpia_id_foreign` FOREIGN KEY (`dpia_id`) REFERENCES `dpias` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dpia_items_dpia_impact_id_foreign` FOREIGN KEY (`dpia_impact_id`) REFERENCES `dpia_impacts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `dpia_items_dpia_risk_id_foreign` FOREIGN KEY (`dpia_risk_id`) REFERENCES `dpia_risks` (`id`) ON DELETE SET NULL,
  CONSTRAINT `dpia_items_privacy_security_id_foreign` FOREIGN KEY (`privacy_security_id`) REFERENCES `privacy_security` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Singoli elementi di rischio analizzati all''interno di una DPIA';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dpia_risks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dpia_risks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome del rischio (es. Accesso non autorizzato, Furto dati)',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione dello scenario di rischio',
  `extra_value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Valore o parametro aggiuntivo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Catalogo delle minacce e tipologie di rischio privacy';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `dpias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dpias` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `processing_activity_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Titolo della valutazione d''impatto',
  `description_of_processing` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione sistematica dei trattamenti',
  `necessity_assessment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Valutazione di necessità e proporzionalità',
  `is_necessary` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Conferma di necessità del trattamento',
  `is_proportional` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Conferma di proporzionalità del trattamento',
  `status` enum('draft','under_review','completed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft' COMMENT 'Stato della valutazione',
  `dpo_opinion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Parere espresso dal DPO',
  `dpo_signed_by` bigint unsigned DEFAULT NULL,
  `dpo_signed_at` timestamp NULL DEFAULT NULL COMMENT 'Data e ora della validazione formale del DPO',
  `dpo_signature_hash` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Hash SHA-256 del contenuto DPIA al momento della firma, per rilevare manomissioni successive',
  `completion_date` date DEFAULT NULL COMMENT 'Data di completamento dell''analisi',
  `next_review_date` date DEFAULT NULL COMMENT 'Data di prossima revisione obbligatoria',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dpias_company_id_foreign` (`company_id`),
  KEY `dpias_processing_activity_id_foreign` (`processing_activity_id`),
  KEY `dpias_dpo_signed_by_foreign` (`dpo_signed_by`),
  CONSTRAINT `dpias_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dpias_dpo_signed_by_foreign` FOREIGN KEY (`dpo_signed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `dpias_processing_activity_id_foreign` FOREIGN KEY (`processing_activity_id`) REFERENCES `processing_activities` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Valutazioni d''impatto sulla protezione dei dati (DPIA - Art. 35 GDPR)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `email_bounces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `email_bounces` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mail_account_id` bigint unsigned DEFAULT NULL,
  `failed_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Indirizzo destinatario per cui il recapito è fallito',
  `bounce_type` enum('hard','soft','unknown') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unknown' COMMENT 'Classificazione del bounce',
  `diagnostic_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Diagnostic-Code del DSN (es. smtp; 550 5.1.1)',
  `status_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Status del DSN (es. 5.1.1)',
  `raw_headers` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Header grezzi del messaggio di bounce',
  `source_message_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Message-Id del DSN, per deduplica',
  `reported_at` timestamp NOT NULL COMMENT 'Data/ora di rilevamento del bounce',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_bounces_company_source_unique` (`company_id`,`source_message_id`),
  KEY `email_bounces_mail_account_id_foreign` (`mail_account_id`),
  KEY `email_bounces_company_id_failed_email_index` (`company_id`,`failed_email`),
  CONSTRAINT `email_bounces_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `email_bounces_mail_account_id_foreign` FOREIGN KEY (`mail_account_id`) REFERENCES `mail_accounts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Mancati recapiti (bounce / DSN) rilevati sulle caselle di posta aziendali';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `email_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `email_templates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Codice univoco del template (es. dsar_receipt)',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome identificativo interno',
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Oggetto dell''email',
  `body` longtext COLLATE utf8mb4_unicode_ci COMMENT 'Corpo della mail (supporta HTML e placeholders)',
  `body_html` longtext COLLATE utf8mb4_unicode_ci COMMENT 'Obsoleto: usare body',
  `body_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Versione in testo semplice',
  `placeholders` json DEFAULT NULL COMMENT 'Tag dinamici ammessi (json)',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Stato di attivazione del template',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_templates_company_id_code_unique` (`company_id`,`code`),
  CONSTRAINT `email_templates_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Template e modelli per comunicazioni email automatiche e notifiche privacy';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `employee_type_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee_type_permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID univoco del permesso.',
  `employee_type_id` int NOT NULL COMMENT 'Tipologia di dipendente a cui è assegnato il permesso.',
  `resource_id` bigint unsigned NOT NULL COMMENT 'Risorsa/funzionalità applicativa a cui si riferisce il permesso.',
  `resource` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` enum('viewAny','view','create','update','delete') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'viewAny' COMMENT 'Azione consentita sulla risorsa.',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `emp_type_perm_unique` (`employee_type_id`,`resource_id`,`action`),
  KEY `employee_type_permissions_resource_id_index` (`resource_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Permessi assegnati a ciascuna tipologia di dipendente sulle risorse applicative.';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `employee_type_resource_presets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee_type_resource_presets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID univoco del preset.',
  `employee_type_id` int NOT NULL COMMENT 'Ruolo (EmployeeType) a cui è assegnato il preset.',
  `resource_id` bigint unsigned NOT NULL COMMENT 'Risorsa/procedura applicativa sbloccata per intero da questo preset.',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `emp_type_resource_preset_unique` (`employee_type_id`,`resource_id`),
  KEY `employee_type_resource_presets_resource_id_foreign` (`resource_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Preset di accesso totale (tutte le azioni CRUD) per ruolo/risorsa, affiancati alla matrice granulare employee_type_permissions.';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `employee_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome della tipologia o ruoli (es. dipendente, cda)',
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Icona identificativa dell''inquadramento',
  `companytype` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tipologia aziendale o settore di riferimento',
  `is_external` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Indica se si tratta di un collaboratore/figura esterna',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `source_system` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employee_types_source_unique` (`source_system`,`source_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tipologie e ruoli di inquadramento dei dipendenti e collaboratori';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL COMMENT 'Sede/filiale di assegnazione (unicooam.branches)',
  `smart_working_mode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'non_concesso' COMMENT 'Enum App\\Enums\\SmartWorkingMode',
  `coordinated_by_id` bigint unsigned DEFAULT NULL,
  `supervisor_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no' COMMENT 'Livello di supervisione',
  `employee_type_id` bigint unsigned DEFAULT NULL,
  `employee_roles` json DEFAULT NULL,
  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome',
  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Cognome',
  `tax_code` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice Fiscale',
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email aziendale o personale',
  `pec` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'PEC personale o aziendale dedicata',
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Recapito telefonico',
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Reparto aziendale (HR, IT, Sales, ecc.)',
  `job_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Mansione e livello di autorizzazione privacy',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Rapporto attivo',
  `oam_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero iscrizione OAM (se applicabile)',
  `oam_at` date DEFAULT NULL COMMENT 'Data iscrizione o rinnovo OAM',
  `oam_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Denominazione o sezione specifica OAM',
  `oam_dismissed_at` date DEFAULT NULL COMMENT 'Data di cessazione o revoca iscrizione OAM',
  `ivass_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero iscrizione IVASS/RUI (se applicabile)',
  `numero_iscrizione_rui` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero RUI (Registro Unico Intermediari Assicurativi)',
  `hired_at` date DEFAULT NULL COMMENT 'Data di assunzione o inizio collaborazione',
  `terminated_at` date DEFAULT NULL COMMENT 'Data di cessazione del rapporto',
  `privacy_role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ruolo designato ai fini privacy (es. autorizzato al trattamento)',
  `purpose` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Finalità del trattamento dati affidato',
  `data_subjects` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Categorie di interessati gestiti',
  `data_categories` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Categorie di dati trattati',
  `retention_period` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tempi di conservazione dei dati gestiti',
  `extra_eu_transfer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Eventuale trasferimento dati fuori dall''UE',
  `security_measures` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Misure di sicurezza tecniche e organizzative',
  `privacy_data` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Note accessorie o riferimenti a nomine esterne',
  `is_structure` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Utente di struttura/backoffice',
  `is_ghost` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Utenza tecnica di sistema',
  `anonymized_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL COMMENT 'Utente che ha creato il record',
  `updated_by` bigint unsigned DEFAULT NULL COMMENT 'Utente che ha modificato per ultimo il record',
  `deleted_by` bigint unsigned DEFAULT NULL COMMENT 'Utente che ha cancellato il record',
  `source_system` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_external` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_source_unique` (`source_system`,`source_id`),
  KEY `employees_company_id_foreign` (`company_id`),
  KEY `employees_user_id_foreign` (`user_id`),
  KEY `employees_employee_type_id_foreign` (`employee_type_id`),
  KEY `employees_coordinated_by_id_foreign` (`coordinated_by_id`),
  CONSTRAINT `employees_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `employees_coordinated_by_id_foreign` FOREIGN KEY (`coordinated_by_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employees_employee_type_id_foreign` FOREIGN KEY (`employee_type_id`) REFERENCES `employee_types` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Anagrafica dipendenti e collaboratori soggetti ad autorizzazione privacy';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `external_processor_audits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `external_processor_audits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `external_processor_id` bigint unsigned NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Es. Audit Annuale Sicurezza 2026',
  `audit_date` date NOT NULL COMMENT 'Data in cui è stato effettuato o inviato l''audit',
  `sent_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `status` enum('planned','pending_answers','under_review','completed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planned',
  `result` enum('compliant','compliant_with_conditions','non_compliant') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `next_audit_due` date DEFAULT NULL COMMENT 'Scadenza per il prossimo audit',
  `dpo_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Note interne del DPO',
  `corrective_actions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Azioni richieste al fornitore',
  `vendor_answers` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Risposte testuali fornite dal fornitore tramite il questionario pubblico',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `external_processor_audits_token_unique` (`token`),
  KEY `external_processor_audits_external_processor_id_foreign` (`external_processor_id`),
  CONSTRAINT `external_processor_audits_external_processor_id_foreign` FOREIGN KEY (`external_processor_id`) REFERENCES `external_processors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `external_processor_employee`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `external_processor_employee` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `external_processor_id` bigint unsigned NOT NULL,
  `employee_id` bigint unsigned NOT NULL,
  `status` enum('pending','approved','revoked') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `nda_signed` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'L''operatore ha firmato l''accordo di riservatezza per questo incarico?',
  `approved_at` date DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `external_processor_employee_unique` (`external_processor_id`,`employee_id`),
  KEY `external_processor_employee_employee_id_foreign` (`employee_id`),
  CONSTRAINT `external_processor_employee_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `external_processor_employee_external_processor_id_foreign` FOREIGN KEY (`external_processor_id`) REFERENCES `external_processors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `external_processor_privacy_security`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `external_processor_privacy_security` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `external_processor_id` bigint unsigned NOT NULL,
  `privacy_security_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ext_proc_sec_proc_fk` (`external_processor_id`),
  KEY `ext_proc_sec_sec_fk` (`privacy_security_id`),
  CONSTRAINT `ext_proc_sec_proc_fk` FOREIGN KEY (`external_processor_id`) REFERENCES `external_processors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ext_proc_sec_sec_fk` FOREIGN KEY (`privacy_security_id`) REFERENCES `privacy_securities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `external_processors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `external_processors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `vat_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pec` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dpo_contact` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `legal_representative` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `eu_representative` text COLLATE utf8mb4_unicode_ci,
  `processing_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `contract_date` date DEFAULT NULL,
  `has_dpa_signed` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Indica la sottoscrizione del DPA ex Art. 28',
  `dpa_signed_at` date DEFAULT NULL COMMENT 'Data di firma dell''accordo DPA',
  `dpa_expires_at` date DEFAULT NULL COMMENT 'Data di scadenza della nomina DPA',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `general_authorization_granted` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Abbiamo concesso l''autorizzazione generale all''uso di sub-responsabili nel DPA?',
  `sub_processors_list_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Link alla pagina web dove il fornitore pubblica i suoi sub-fornitori (es. la pagina AWS Sub-processors)',
  `transfers_outside_eea` tinyint(1) NOT NULL DEFAULT '0',
  `is_critical_service` tinyint(1) NOT NULL DEFAULT '0',
  `is_training_provider` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `source_system` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `external_processors_source_unique` (`source_system`,`source_id`),
  KEY `external_processors_company_id_foreign` (`company_id`),
  CONSTRAINT `external_processors_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `fornitoris`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fornitoris` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ID univoco del fornitore/agente',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome del referente',
  `stipulated_at` date DEFAULT NULL COMMENT 'Data stipula contratto collaborazione',
  `pec` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Indirizzo Posta Elettronica Certificata',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Descrizione',
  `email_private` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supervisor_type` enum('no','si','filiale') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no' COMMENT 'Se supervisore indicare e specificare se di filiale',
  `oam` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Oam',
  `oam_at` date DEFAULT NULL COMMENT 'Data iscrizione OAM',
  `oam_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Denominazione sociale registrata in OAM',
  `numero_iscrizione_rui` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero iscrizione OAM',
  `ivass` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice di iscrizione IVASS',
  `ivass_at` date DEFAULT NULL COMMENT 'Data iscrizione IVASS',
  `dismissed_at` date DEFAULT NULL COMMENT 'Data cessazione rapporto',
  `ivass_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Denominazione IVASS',
  `ivass_section` enum('A','B','C','D','E') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Sezione IVASS',
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Agente / Mediatore / Consulente / Call Center',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Indica se agente è attualmente convenzionato',
  `is_art108` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Esente art. 108 - ex art. 128-novies TUB',
  `company_branch_id` int unsigned DEFAULT NULL COMMENT 'Filiale di riferimento',
  `coordinated_type` int unsigned DEFAULT NULL COMMENT 'ID del dipendente coordinatore',
  `coordinated_id` int unsigned DEFAULT NULL COMMENT 'ID dell''agente coordinatore',
  `user_id` bigint unsigned DEFAULT NULL COMMENT 'ID dell''utente collegato',
  `oam_dismissed_at` date DEFAULT NULL COMMENT 'Data revoca OAM',
  `welcome_bonus` decimal(10,2) DEFAULT NULL COMMENT 'Premio benvenuto',
  `campagna` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice campagna',
  `available_at` date DEFAULT NULL COMMENT 'Data disponibilità agente',
  `budget` decimal(10,2) DEFAULT NULL COMMENT 'Budget agente',
  `codice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coge` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `natoil` date DEFAULT NULL COMMENT 'Data di nascita',
  `indirizzo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Indirizzo',
  `comune` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Comune di residenza',
  `cap` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice di avviamento postale',
  `prov` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Provincia',
  `tel` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero di telefono',
  `coordinatore` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome del coordinatore di riferimento',
  `piva` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Partita IVA',
  `cf` char(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice fiscale',
  `nomecoge` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome per la contabilità',
  `nomefattura` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome da utilizzare in fattura',
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anticipo` decimal(15,2) DEFAULT NULL COMMENT 'Quota fissa mensile erogata come anticipo provvigionale',
  `enasarco` enum('no','monomandatario','plurimandatario','societa') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'plurimandatario' COMMENT 'Tipo di mandato ENASARCO',
  `anticipo_residuo` decimal(15,2) DEFAULT NULL COMMENT 'Debito residuo dell''agente verso il mediatore per anticipi da recuperare',
  `contributo` decimal(15,2) DEFAULT NULL COMMENT 'Importo del contributo spese',
  `contributo_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Contributo spese' COMMENT 'Descrizione del contributo spese',
  `anticipo_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Anticipo attuale' COMMENT 'Descrizione dell''anticipo',
  `issubfornitore` tinyint DEFAULT NULL COMMENT '1 se l''agente opera tramite un altro intermediario',
  `operatore` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `iscollaboratore` tinyint(1) DEFAULT NULL COMMENT 'Indica se è un collaboratore (1) o meno (0)',
  `isdipendente` tinyint(1) DEFAULT '0' COMMENT 'Indica se è un dipendente (1) o meno (0)',
  `regione` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `citta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL COMMENT 'Timestamp di cancellazione (soft delete)',
  `created_at` timestamp NULL DEFAULT NULL COMMENT 'Timestamp di creazione del record',
  `updated_at` timestamp NULL DEFAULT NULL COMMENT 'Timestamp di ultimo aggiornamento',
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '5c044917-15b3-4471-90c9-38061fcca754',
  `contributoperiodicita` smallint DEFAULT NULL COMMENT 'Frequenza addebito costi (1=Mensile, 3=Trimestrale, etc.)',
  `contributodalmese` date DEFAULT NULL,
  `fornitorirole_id` int DEFAULT NULL,
  `branch_id` bigint DEFAULT NULL,
  `employee_roles` json DEFAULT NULL COMMENT 'Ruoli (nomi EmployeeType) associati a questo fornitore, stessa struttura di employees.employee_roles',
  PRIMARY KEY (`id`),
  KEY `piva` (`piva`),
  KEY `company_id` (`company_id`),
  KEY `fornitorirole_id` (`fornitorirole_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Anagrafica Agenti di commercio / Collaboratori (Fornitori di servizi)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `holdings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `holdings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID univoco della holding',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome o Ragione Sociale della Holding / Gruppo',
  `drive_folder_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID della cartella Google Drive della holding, sotto cui vengono create le cartelle delle company figlie',
  `vat_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Partita IVA',
  `tax_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice Fiscale',
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Sede Legale',
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email di contatto',
  `pec` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'PEC Ufficiale',
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Recapito telefonico',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione o note sul gruppo societario',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Stato attivo della holding',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `incoming_emails`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `incoming_emails` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mail_account_id` bigint unsigned DEFAULT NULL,
  `message_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Message-Id RFC 5322, normalizzato senza parentesi angolari',
  `in_reply_to` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `references` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Catena References dell''header, separata da spazi',
  `thread_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Identificativo di conversazione (prima reference o message_id)',
  `from_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to` json DEFAULT NULL,
  `cc` json DEFAULT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body_text` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `body_html` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `received_at` timestamp NOT NULL COMMENT 'Data del messaggio dal server',
  `is_read` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Letta dal DPO nel pannello',
  `classification` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Esito del classificatore, enum App\\Enums\\EmailClassification',
  `data_subject_request_id` bigint unsigned DEFAULT NULL,
  `complaint_registry_id` bigint unsigned DEFAULT NULL COMMENT 'Riferimento debole a complaint_registry.id (connessione mysql_unicooam)',
  `drive_folder_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `incoming_emails_company_message_unique` (`company_id`,`message_id`),
  KEY `incoming_emails_mail_account_id_foreign` (`mail_account_id`),
  KEY `incoming_emails_data_subject_request_id_foreign` (`data_subject_request_id`),
  KEY `incoming_emails_company_id_thread_id_index` (`company_id`,`thread_id`),
  KEY `incoming_emails_company_id_is_read_index` (`company_id`,`is_read`),
  KEY `incoming_emails_complaint_registry_id_index` (`complaint_registry_id`),
  CONSTRAINT `incoming_emails_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `incoming_emails_data_subject_request_id_foreign` FOREIGN KEY (`data_subject_request_id`) REFERENCES `data_subject_requests` (`id`) ON DELETE SET NULL,
  CONSTRAINT `incoming_emails_mail_account_id_foreign` FOREIGN KEY (`mail_account_id`) REFERENCES `mail_accounts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Archivio delle email lette dalle caselle DPO/PEC (non solo quelle che diventano DSAR)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lead_return_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lead_return_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `clientable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clientable_id` bigint unsigned DEFAULT NULL,
  `status` enum('bounce','opt_out_requested','converted') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bounce' COMMENT 'Motivazione del reso',
  `reported_at` timestamp NULL DEFAULT NULL COMMENT 'Data e ora della segnalazione',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lead_return_logs_company_id_foreign` (`company_id`),
  KEY `lead_return_logs_clientable_type_clientable_id_index` (`clientable_type`,`clientable_id`),
  CONSTRAINT `lead_return_logs_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro dei lead scartati o resi dai partner (es. errati o opt-out)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lead_transfers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lead_transfers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `leadable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `leadable_id` bigint unsigned NOT NULL,
  `purchaserable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchaserable_id` bigint unsigned NOT NULL,
  `transferred_at` timestamp NULL DEFAULT NULL COMMENT 'Data e ora esecuzione del trasferimento',
  `price` decimal(10,2) DEFAULT NULL COMMENT 'Prezzo o corrispettivo di cessione',
  `transfer_method` enum('api_tls','sftp','encrypted_csv') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'api_tls' COMMENT 'Canale di trasmissione protetta adottato',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lead_transfers_company_id_foreign` (`company_id`),
  KEY `lead_transfers_leadable_type_leadable_id_index` (`leadable_type`,`leadable_id`),
  KEY `lead_transfers_purchaserable_type_purchaserable_id_index` (`purchaserable_type`,`purchaserable_id`),
  CONSTRAINT `lead_transfers_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro della cessione e trasferimento sicuro dei lead a terzi';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mail_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mail_accounts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Etichetta (es. PEC Ufficiale, Google Privacy)',
  `type` enum('email','pec','bounce') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'email' COMMENT 'Tipologia di casella',
  `email_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Indirizzo email o PEC gestito',
  `auth_type` enum('password','oauth2') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'password' COMMENT 'Metodo di autenticazione',
  `provider` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Provider OAuth (es. google, microsoft, custom)',
  `imap_host` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Host server IMAP',
  `imap_port` int NOT NULL DEFAULT '993' COMMENT 'Porta IMAP',
  `imap_encryption` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ssl' COMMENT 'Crittografia (ssl, tls, null)',
  `imap_username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Username / Email di autenticazione',
  `imap_password` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Password cifrata per Basic Auth / App Password',
  `smtp_host` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Host server SMTP per l''invio',
  `smtp_port` int DEFAULT NULL COMMENT 'Porta SMTP',
  `smtp_encryption` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Crittografia SMTP (ssl, tls, null)',
  `smtp_username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Username SMTP, se diverso da email_address',
  `smtp_password` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Password cifrata per l''invio SMTP (Basic Auth / App Password)',
  `access_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Access Token cifrato per OAuth2',
  `refresh_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Refresh Token cifrato per rinnovo automatico',
  `token_expires_at` timestamp NULL DEFAULT NULL COMMENT 'Scadenza dell''Access Token',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Stato del polling automatico',
  `last_synced_at` timestamp NULL DEFAULT NULL COMMENT 'Ultima scansione IMAP completata',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mail_accounts_company_id_foreign` (`company_id`),
  CONSTRAINT `mail_accounts_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Configurazione caselle IMAP con supporto Basic Auth e OAuth 2.0 (Google, Microsoft)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` varchar(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collection_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `conversions_disk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint unsigned NOT NULL,
  `manipulations` json NOT NULL,
  `custom_properties` json NOT NULL,
  `generated_conversions` json NOT NULL,
  `responsive_images` json NOT NULL,
  `order_column` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_uuid_unique` (`uuid`),
  KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `media_order_column_index` (`order_column`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'UUID univoco notifica',
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Classe della notifica di sistema',
  `notifiable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Payload e contenuto della notifica in JSON',
  `read_at` timestamp NULL DEFAULT NULL COMMENT 'Data e ora di avvenuta lettura',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_company_id_foreign` (`company_id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`),
  CONSTRAINT `notifications_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Coda notifiche di sistema per scadenze DSAR, allerte breach e DPIA';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `opt_outs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `opt_outs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fiscal_code` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `channel` enum('all','phone','email','sms') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `source` enum('direct_request','rpo','client_request','dsar') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'direct_request',
  `client_controller_id` bigint unsigned DEFAULT NULL,
  `opt_out_at` datetime NOT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `opt_outs_client_controller_id_foreign` (`client_controller_id`),
  KEY `opt_outs_phone_index` (`phone`),
  KEY `opt_outs_email_index` (`email`),
  KEY `opt_outs_fiscal_code_index` (`fiscal_code`),
  KEY `opt_outs_company_id_foreign` (`company_id`),
  CONSTRAINT `opt_outs_client_controller_id_foreign` FOREIGN KEY (`client_controller_id`) REFERENCES `client_controllers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `opt_outs_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `privacy_assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `privacy_assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asset_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome dell''asset (es. Server BD, Archivio Cartaceo)',
  `type` enum('hardware','software','cloud_service','paper_archive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Natura dell''asset',
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Responsabile della custodia/gestione',
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ubicazione fisica o logica dell''asset',
  `ownerable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ownerable_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `privacy_assets_company_id_foreign` (`company_id`),
  KEY `privacy_assets_ownerable_type_ownerable_id_index` (`ownerable_type`,`ownerable_id`),
  CONSTRAINT `privacy_assets_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Inventario degli strumenti e risorse contenenti dati personali';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `privacy_data_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `privacy_data_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Identificativo univoco di sistema',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome della categoria dati',
  `category` enum('comuni','particolari','giudiziari') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'comuni' COMMENT 'Classificazione ex Art. 6, 9, 10 GDPR',
  `retention_years` int DEFAULT NULL COMMENT 'Anni standard di conservazione previsti',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `privacy_data_types_slug_unique` (`slug`),
  KEY `privacy_data_types_created_by_foreign` (`created_by`),
  KEY `privacy_data_types_updated_by_foreign` (`updated_by`),
  CONSTRAINT `privacy_data_types_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `privacy_data_types_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Classificazione delle categorie di dati gestiti secondo il GDPR';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `privacy_legal_bases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `privacy_legal_bases` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Titolo base giuridica (es. Consenso, Esecuzione contratto)',
  `reference_article` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Art. 6 par. 1' COMMENT 'Riferimento all''articolo del GDPR',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Spiegazione dell''ambito normativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Catalogo delle basi giuridiche del trattamento (Art. 6 e 9 GDPR)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `privacy_retentions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `privacy_retentions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `data_category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Categoria di dati applicata',
  `purpose` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Finalità del trattamento a cui si applica',
  `retention_value` int NOT NULL COMMENT 'Valore numerico della durata',
  `retention_unit` enum('hours','days','months','years','permanent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Unità di misura temporale',
  `start_trigger` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Evento di avvio del conteggio (es. Chiusura contratto)',
  `legal_basis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Base giuridica dell''obbligo di conservazione',
  `end_action` enum('delete','anonymize','manual_review','archive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'delete',
  `legal_reference` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Normativa di riferimento (es. Art. 2220 C.C.)',
  `applies_to_model` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Chiave del modello a cui applicare l''enforcement automatico (vedi PrivacyRetention::MODEL_MAP)',
  `date_column` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Colonna data del modello da cui calcolare la scadenza (es. terminated_at)',
  `is_active` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Abilita l''enforcement automatico per questa policy',
  `last_enforced_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Regole e tempi di conservazione dei dati (Data Retention Policy)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `privacy_securities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `privacy_securities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice identificativo (es. SEC-01)',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Titolo della misura di sicurezza',
  `type` enum('technical','organizational','physical') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'technical',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione della misura standard',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Catalogo globale delle misure di sicurezza di riferimento (Art. 32 GDPR)';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `privacy_security`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `privacy_security` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `privacy_security_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Titolo della misura applicata',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione dell''attuazione specifica',
  `type` enum('technical','organizational','physical') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'technical',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Stato: Attivo, In Implementazione, Pianificato',
  `risk_level` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Livello di rischio mitigato',
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Responsabile dell''applicazione',
  `last_reviewed_at` timestamp NULL DEFAULT NULL COMMENT 'Data ultima verifica dell''efficacia',
  `next_review_due` timestamp NULL DEFAULT NULL COMMENT 'Data prossima revisione programmata',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `privacy_security_company_id_foreign` (`company_id`),
  KEY `privacy_security_privacy_security_id_foreign` (`privacy_security_id`),
  CONSTRAINT `privacy_security_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `privacy_security_privacy_security_id_foreign` FOREIGN KEY (`privacy_security_id`) REFERENCES `privacy_securities` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro operativo delle misure di sicurezza attuate dalla singola azienda';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `privacy_subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `privacy_subjects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome della categoria interessati (es. Dipendenti, Minori, Pazienti)',
  `industry_sector` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Settore merceologico',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Note identificative della categoria',
  `data_source` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Origine prevalente dei dati',
  `has_vulnerable_subjects` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Indica se comprende soggetti vulnerabili',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro delle categorie di interessati censiti e relative vulnerabilità';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `processing_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `processing_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'controller',
  `client_controller_id` bigint unsigned DEFAULT NULL,
  `purposes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `legal_basis` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `data_subject_categories` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `recipients` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `has_third_country_transfers` tinyint(1) NOT NULL DEFAULT '0',
  `third_countries_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `retention_policy` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `processing_activities_company_id_foreign` (`company_id`),
  KEY `processing_activities_client_controller_id_foreign` (`client_controller_id`),
  CONSTRAINT `processing_activities_client_controller_id_foreign` FOREIGN KEY (`client_controller_id`) REFERENCES `client_controllers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `processing_activities_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `processing_activity_privacy_data_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `processing_activity_privacy_data_type` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `processing_activity_id` bigint unsigned NOT NULL,
  `privacy_data_type_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `pa_pdt_activity_id_foreign` (`processing_activity_id`),
  KEY `pa_pdt_data_type_id_foreign` (`privacy_data_type_id`),
  CONSTRAINT `pa_pdt_activity_id_foreign` FOREIGN KEY (`processing_activity_id`) REFERENCES `processing_activities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pa_pdt_data_type_id_foreign` FOREIGN KEY (`privacy_data_type_id`) REFERENCES `privacy_data_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `processing_activity_privacy_security`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `processing_activity_privacy_security` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `processing_activity_id` bigint unsigned NOT NULL,
  `privacy_security_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `pa_ps_activity_id_foreign` (`processing_activity_id`),
  KEY `pa_ps_security_id_foreign` (`privacy_security_id`),
  CONSTRAINT `pa_ps_activity_id_foreign` FOREIGN KEY (`processing_activity_id`) REFERENCES `processing_activities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pa_ps_security_id_foreign` FOREIGN KEY (`privacy_security_id`) REFERENCES `privacy_securities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `processing_activity_software_application`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `processing_activity_software_application` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `processing_activity_id` bigint unsigned NOT NULL,
  `software_application_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pa_sa_unique` (`processing_activity_id`,`software_application_id`),
  KEY `pa_sa_software_application_id_foreign` (`software_application_id`),
  CONSTRAINT `pa_sa_processing_activity_id_foreign` FOREIGN KEY (`processing_activity_id`) REFERENCES `processing_activities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pa_sa_software_application_id_foreign` FOREIGN KEY (`software_application_id`) REFERENCES `software_applications` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Software/SaaS effettivamente impiegati in ciascun trattamento';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome o titolo della registrazione',
  `registrable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registrable_id` bigint unsigned DEFAULT NULL,
  `value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Valore registrato',
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice o numero protocollo',
  `code_internal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice identificativo interno',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione dell''evento o autorizzazione',
  `start_at` timestamp NULL DEFAULT NULL COMMENT 'Data di decorrenza ed efficacia',
  `end_at` timestamp NULL DEFAULT NULL COMMENT 'Data di scadenza o termine',
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Motivazione formale o note aggiuntive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `registrations_company_id_foreign` (`company_id`),
  KEY `registrations_registrable_type_registrable_id_index` (`registrable_type`,`registrable_id`),
  CONSTRAINT `registrations_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro generale eventi, autorizzazioni e variazioni sulle entità aziendali';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `remediations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `remediations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `remediation_type` enum('AML','Gestione Reclami','Monitoraggio Rete','Privacy','Trasparenza','Assetto Organizzativo') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'categorizzare il rimedio',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'nome rimedio',
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'codice rimedio',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `timeframe_hours` int DEFAULT NULL,
  `timeframe_desc` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `remediations_remediation_type_index` (`remediation_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro dettaglio dei rimedi obbligatori per le anomalie rilevate';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `resources`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resources` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID univoco della risorsa.',
  `app_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Applicazione di appartenenza della risorsa (es. CRM, PORTALE_OAM, FINANCE).',
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Identificatore univoco della risorsa all''interno dell''app (es. employees).',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome leggibile della risorsa (es. Dipendenti).',
  `group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Gruppo di menu a cui appartiene la risorsa (es. Anagrafiche).',
  `min_plan` enum('BASE','MEDIUM','FULL') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BASE' COMMENT 'Piano minimo richiesto per accedere alla risorsa.',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `res_app_key_unique` (`app_name`,`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Risorse/funzionalità applicative disponibili, raggruppabili per app e piano.';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `socialite_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `socialite_users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `provider` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Provider OAuth (es. google, microsoft)',
  `provider_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ID univoco restituito dal provider OAuth',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `socialite_users_user_id_foreign` (`user_id`),
  CONSTRAINT `socialite_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Account di autenticazione esterna OAuth/Social associati agli utenti';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `software_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `software_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `software_category_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome dell''applicativo o del servizio',
  `provider_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Fornitore/Produttore del software',
  `website_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'URL del sito web del fornitore',
  `api_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Endpoint API principale se integrato',
  `sandbox_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Endpoint ambiente di test/sandbox',
  `api_key_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'URL di gestione chiavi API',
  `api_parameters` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Parametri di configurazione API extra',
  `is_cloud` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Indica se è in Cloud/SaaS (1) o On-Premise (0)',
  `is_data_eu` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Indica se i Data Center sono ubicati nell''UE',
  `is_iso27001_certified` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Certificazione ISO/IEC 27001 del fornitore',
  `apikey` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'API Key memorizzata per eventuali integrazioni',
  `wallet_balance` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Credito/Saldo residuo su servizi a consumo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `software_applications_company_id_foreign` (`company_id`),
  KEY `software_applications_software_category_id_foreign` (`software_category_id`),
  CONSTRAINT `software_applications_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `software_applications_software_category_id_foreign` FOREIGN KEY (`software_category_id`) REFERENCES `software_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Censimento dei software, applicativi e servizi SaaS in uso';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `software_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `software_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome categoria (es. CRM, Gestionale, HR)',
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Codice identificativo sintetico',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione dell''ambito software',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Categorie di classificazione dei software aziendali';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `suspicious_activity_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suspicious_activity_reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Logical FK: db_bpm.companies',
  `client_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reportable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reportable_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reported_at` timestamp NULL DEFAULT NULL,
  `anomalies_codes` json DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','investigated','reported','archived') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `suspicious_activity_reports_reportable_type_reportable_id_index` (`reportable_type`,`reportable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro dettaglio delle segnalazioni di attività sospette';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_courses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome del corso',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descrizione/contenuti del corso',
  `provider` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Erogatore del corso (interno o esterno)',
  `trainer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Docente di riferimento',
  `delivery_mode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Modalità di erogazione (online, aula, e-learning...)',
  `default_hours` decimal(4,1) DEFAULT NULL COMMENT 'Durata standard in ore',
  `validity_months` smallint unsigned DEFAULT NULL COMMENT 'Validità/riverifica periodica in mesi, se prevista',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `training_courses_company_id_name_unique` (`company_id`,`name`),
  CONSTRAINT `training_courses_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Catalogo dei corsi di formazione riutilizzabili, associati alle singole sessioni in training_records';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `training_course_id` bigint unsigned DEFAULT NULL,
  `ownerable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ownerable_id` bigint unsigned DEFAULT NULL,
  `course_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Titolo del corso erogato',
  `course_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Contenuti e programma formattivo',
  `provider` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ente organizzatore o piattaforma e-learning',
  `trainer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nome del docente o relatore',
  `delivery_mode` enum('in_person','online','blended','on_the_job','webinar') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'in_person' COMMENT 'Modalità di erogazione',
  `training_date` date DEFAULT NULL COMMENT 'Data di svolgimento della formazione',
  `expiry_date` date DEFAULT NULL COMMENT 'Data di scadenza della validità',
  `hours` decimal(4,1) DEFAULT NULL COMMENT 'Durata del corso in ore',
  `outcome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Esito dell''apprendimento (Superato, Non superato)',
  `score` decimal(5,2) DEFAULT NULL COMMENT 'Punteggio del test finale',
  `certificate_issued` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Rilascio dell''attestato di partecipazione',
  `certificate_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numero univoco di attestato',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Note operative',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `training_records_company_id_foreign` (`company_id`),
  KEY `training_records_ownerable_type_ownerable_id_index` (`ownerable_type`,`ownerable_id`),
  KEY `training_records_training_course_id_foreign` (`training_course_id`),
  CONSTRAINT `training_records_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `training_records_training_course_id_foreign` FOREIGN KEY (`training_course_id`) REFERENCES `training_courses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro dei corsi di formazione sulla privacy del personale';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `transfer_impact_assessments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transfer_impact_assessments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `external_processor_id` bigint unsigned NOT NULL,
  `destination_country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Paese di destinazione (es. USA, India)',
  `transfer_mechanism` enum('adequacy_decision','scc','bcr','derogation') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fisa_702_applicable` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Il fornitore è soggetto a normative di sorveglianza estere (es. FISA 702 USA)?',
  `technical_measures` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Es. Crittografia E2E, BYOK (Bring Your Own Key), Pseudonimizzazione',
  `organizational_measures` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Es. Policy interne, limitazione accessi',
  `contractual_measures` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Es. Obbligo di notifica in caso di richieste governative',
  `result` enum('approved','approved_with_measures','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `assessment_date` date NOT NULL,
  `next_review_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transfer_impact_assessments_external_processor_id_foreign` (`external_processor_id`),
  CONSTRAINT `transfer_impact_assessments_external_processor_id_foreign` FOREIGN KEY (`external_processor_id`) REFERENCES `external_processors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `holding_id` int DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `last_company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_id` bigint unsigned DEFAULT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_last_company_id_foreign` (`last_company_id`),
  KEY `users_profile_type_profile_id_index` (`profile_type`,`profile_id`),
  CONSTRAINT `users_last_company_id_foreign` FOREIGN KEY (`last_company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `websites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `websites` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID univoco del sito',
  `company_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID della company proprietaria (FK su companies)',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nome del sito',
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tipologia sito (es. vetrina, e-commerce, landing)',
  `clienti_id` int unsigned DEFAULT NULL COMMENT 'Mandante di riferimento / ID cliente esterno',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Stato di attivazione del sito (1 = Attivo, 0 = Inattivo)',
  `domain` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Dominio o sottodominio principale (es. www.races.it)',
  `is_typical` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Sito utilizzato per attività tipica aziendale (1 = Sì, 0 = No)',
  `privacy_date` date DEFAULT NULL COMMENT 'Data ultimo aggiornamento privacy policy',
  `transparency_date` date DEFAULT NULL COMMENT 'Data ultimo aggiornamento trasparenza',
  `privacy_prior_date` date DEFAULT NULL COMMENT 'Data precedente aggiornamento privacy policy',
  `transparency_prior_date` date DEFAULT NULL COMMENT 'Data precedente aggiornamento trasparenza',
  `url_privacy` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'URL completo alla pagina privacy policy',
  `url_cookies` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'URL completo alla pagina cookie policy',
  `is_footercompilant` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Indica se il footer contiene i dati legali ed è conforme GDPR (1 = Sì)',
  `url_transparency` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'URL completo alla pagina di trasparenza / dati societari',
  `is_iso27001_certified` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Indica se il sito risiede su infrastruttura certificata ISO 27001',
  `websiteable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `websiteable_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL COMMENT 'Data e ora di Referenza per eliminazione logica',
  PRIMARY KEY (`id`),
  KEY `websites_websiteable_type_websiteable_id_index` (`websiteable_type`,`websiteable_id`),
  KEY `websites_is_active_index` (`is_active`),
  KEY `websites_domain_index` (`domain`),
  KEY `websites_company_id_foreign` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro dei siti web e delle landing page gestite dal network con tracciamento conformità legale';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2024_01_01_000001_create_core_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2024_01_01_000002_create_anagrafiche_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2024_01_01_000003_create_software_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2024_01_01_000004_create_gdpr_registro_and_dpia_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2024_01_01_000005_create_gdpr_operations_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2024_01_01_000006_create_gdpr_assets_and_rules_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2024_01_01_000007_create_system_utilities_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2024_01_01_000008_create_leads_and_registrations_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2024_01_01_000009_create_processors_and_controllers_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2024_01_01_000010_create_mail_accounts_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2024_01_01_000011_create_employee_types_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2026_06_19_093329_create_websites_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2026_08_15_102340_create_activity_log_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2026_08_15_102340_create_media_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'2026_08_15_102340_create_processing_table.',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19,'2026_08_17_000001_add_employee_type_id_to_employees_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20,'2026_08_17_000002_create_registro_trattamenti_pivot_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (21,'2026_08_18_055717_create_transfer_impact_assessments_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (22,'2026_08_18_060701_create_external_processor_audits_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (23,'2026_08_18_063115_create_client_audits_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24,'2026_08_29_095620_create_client_controller_employee_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (25,'2026_08_29_100648_create_opt_outs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26,'2026_08_29_173000_create_holdings_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27,'2026_09_10_000001_add_source_message_id_to_data_subject_requests_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28,'2026_09_10_000002_normalize_data_subject_request_status',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29,'2026_09_10_000003_add_bounce_type_to_mail_accounts_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30,'2026_09_10_000004_create_email_bounces_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31,'2026_09_10_000005_create_incoming_emails_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (32,'2026_09_10_000007_add_notification_timestamps_to_data_breaches_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (33,'2026_09_11_000001_add_processing_activity_id_to_dpias_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (34,'2026_09_15_100000_consolidate_registro_trattamenti_into_processing_activities',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (35,'2026_09_15_100001_consolidate_data_processors_into_external_processors',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (36,'2026_09_15_100002_add_enforcement_fields_to_privacy_retentions_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (37,'2026_09_15_100003_add_anonymized_at_to_retention_targets',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (38,'2026_09_15_100004_add_dpo_signoff_to_dpias_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (39,'2026_09_15_100005_link_dpia_items_to_risk_impact_catalogs',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (40,'2026_09_15_100006_add_questionnaire_workflow_to_external_processor_audits',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (41,'2026_09_16_221700_add_employee_roles_to_employees_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (42,'2026_09_16_221701_add_profile_columns_to_users_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (43,'2026_09_16_223000_add_role_to_users_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (44,'2026_09_20_141142_add_unicobpm_fields_to_employees_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (46,'2026_09_22_162743_drop_client_audits_table',3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (47,'2026_09_23_130000_add_event_timeline_fields_to_complaint_registry_table',4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (48,'2026_09_23_140000_add_scheda_fields_to_complaint_registry_table',5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (49,'2026_09_23_150000_create_audit_checklist_items_table',6);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (50,'2026_09_23_150100_create_audit_checklist_evaluations_table',7);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (52,'2026_09_23_150200_create_audit_checklist_evaluation_processing_activity_table',8);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (53,'2026_09_24_090000_add_protocol_number_to_data_subject_requests_table',9);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (54,'2026_09_24_100000_add_data_subject_request_id_to_complaint_registry_table',10);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (55,'2026_09_24_110000_add_complaint_registry_id_to_incoming_emails_table',11);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (56,'2026_09_25_101446_add_reporter_fields_to_data_breaches_table',12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (57,'2026_09_25_103852_create_external_processor_employee_table',13);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (58,'2026_09_25_145833_create_processing_activity_software_application_table',14);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (59,'2026_09_25_165507_add_company_id_to_opt_outs_table',15);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (60,'2026_09_25_170325_create_training_courses_table',16);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (61,'2026_09_25_170335_add_training_course_id_to_training_records_table',16);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (62,'2026_09_26_132737_add_billing_fields_to_companies_table',17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (63,'2026_09_26_132916_add_payment_start_date_to_companies_table',18);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (64,'2026_09_26_134612_add_is_active_and_notes_to_companies_table',19);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (65,'2026_09_27_072037_add_smtp_configuration_to_mail_accounts_table',20);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (66,'2026_09_27_101520_add_is_optional_to_audit_checklist_items_table',21);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (67,'2026_09_27_101521_add_is_optional_to_audit_checklist_evaluations_table',21);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (68,'2026_09_27_103607_add_smart_working_mode_to_employees_table',22);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (69,'2026_09_27_145537_add_drive_folder_id_to_audits_table',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (70,'2026_09_27_150123_add_drive_folder_id_to_companies_table',24);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (71,'2026_09_28_085236_change_companies_is_active_default_to_false',25);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (72,'2026_09_28_085237_add_drive_folder_id_to_holdings_table',25);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (73,'2026_09_29_202442_add_drive_folder_to_incoming_emails_table',26);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (74,'2026_09_23_110000_create_shared_tables',27);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (75,'2026_09_23_120000_create_complaint_registry_table',27);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (76,'2026_10_20_235900_ensure_unicogdpr_schema',27);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (77,'2026_10_23_170000_add_body_to_email_templates_table',27);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (78,'2026_11_02_121825_add_microsoft_tenant_id_to_companies_table',27);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (79,'2026_11_15_120728_move_shared_tables_into_unicogdpr',28);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (80,'2026_10_27_100000_add_suite_import_columns_and_permission_tables',29);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (81,'2026_12_03_183459_add_resource_to_employee_type_permissions_table',30);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (82,'2026_12_03_190500_add_supplier_privacy_document_types',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (83,'2026_12_03_191014_add_transfer_and_critical_flags_to_external_processors_table',32);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (84,'2026_12_03_193448_add_training_provider_flag_to_external_processors_table',33);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (85,'2026_12_04_120630_media_model_id_to_string',34);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (86,'2026_12_05_100000_add_legal_representative_to_external_processors_table',35);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (87,'2026_12_06_200238_add_eu_representative_to_external_processors_table',36);
