-- Adminer 4.8.1 PostgreSQL 15.3 dump

\connect "spt";

DROP TABLE IF EXISTS "failed_jobs";
DROP SEQUENCE IF EXISTS failed_jobs_id_seq;
CREATE SEQUENCE failed_jobs_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."failed_jobs" (
    "id" bigint DEFAULT nextval('failed_jobs_id_seq') NOT NULL,
    "uuid" character varying(255) NOT NULL,
    "connection" text NOT NULL,
    "queue" text NOT NULL,
    "payload" text NOT NULL,
    "exception" text NOT NULL,
    "failed_at" timestamp(0) DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT "failed_jobs_pkey" PRIMARY KEY ("id"),
    CONSTRAINT "failed_jobs_uuid_unique" UNIQUE ("uuid")
) WITH (oids = false);


DROP TABLE IF EXISTS "migrations";
DROP SEQUENCE IF EXISTS migrations_id_seq;
CREATE SEQUENCE migrations_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 2147483647 START 89 CACHE 1;

CREATE TABLE "public"."migrations" (
    "id" integer DEFAULT nextval('migrations_id_seq') NOT NULL,
    "migration" character varying(255) NOT NULL,
    "batch" integer NOT NULL,
    CONSTRAINT "migrations_pkey" PRIMARY KEY ("id")
) WITH (oids = false);

INSERT INTO "migrations" ("id", "migration", "batch") VALUES
(2,	'2014_10_12_100000_create_password_resets_table',	1),
(3,	'2019_08_19_000000_create_failed_jobs_table',	1),
(4,	'2019_12_14_000001_create_personal_access_tokens_table',	1),
(5,	'2023_06_20_1687198255_create_mrsd_info_table',	1),
(6,	'2023_06_20_1687198327_create_spt_year_table',	1),
(7,	'2023_06_20_1687198368_create_msk_okrug_table',	1),
(8,	'2023_06_20_1687198392_create_msk_oo_table',	1),
(9,	'2023_06_20_1687198444_create_msk_raion_table',	1),
(10,	'2023_06_20_1687198524_create_spt_access_table',	1),
(11,	'2023_06_20_1687198562_create_spt_api_oo_table',	1),
(12,	'2023_06_20_1687198651_create_spt_cat_table',	1),
(13,	'2023_06_20_1687198667_create_spt_check_table',	1),
(14,	'2023_06_20_1687198694_create_spt_check_question_table',	1),
(15,	'2023_06_20_1687198709_create_spt_doljn_table',	1),
(16,	'2023_06_20_1687198738_create_spt_klass_table',	1),
(17,	'2023_06_20_1687198758_create_spt_kod_table',	1),
(18,	'2023_06_20_1687198786_create_spt_login_table',	1),
(19,	'2023_06_20_1687198892_create_spt_news_table',	1),
(20,	'2023_06_20_1687198907_create_spt_norma_table',	1),
(21,	'2023_06_20_1687198932_create_spt_norma_list_table',	1),
(22,	'2023_06_20_1687199077_create_spt_rez_table',	1),
(23,	'2023_06_20_1687199671_create_spt_rez_decode_table',	1),
(24,	'2023_06_20_1687199716_create_spt_users_table',	1),
(25,	'2023_06_20_1687199838_create_spt_users_oo_table',	1),
(26,	'2023_06_20_1687200082_create_online_pars_oo_a_table',	1),
(27,	'2023_06_20_1687200292_create_spt_arrived_table',	1),
(28,	'2023_06_20_1687201006_create_spt_monitoring_table',	1),
(29,	'2023_06_20_1687201597_create_spt_q_table',	1),
(30,	'2023_07_09_1687291600_create_spt_stan_table',	1),
(31,	'2023_07_14_071905_create_dynamic_page_data_table',	1),
(32,	'2023_07_16_01320091600_create_spt_spr_faktor_table',	1),
(33,	'2023_07_16_01320091600_create_spt_spr_status_table',	1),
(34,	'2023_07_16_23100091600_create_spt_spr_access_type_table',	1),
(35,	'2023_07_16_2387199688_create_spt_type_table',	1),
(36,	'2023_07_17_01277291599_create_spt_has_scale_table',	1),
(37,	'2023_07_17_0248199853_create_spt_users_type_table',	1),
(38,	'2023_07_17_1687291599_create_spt_scale_table',	1),
(39,	'2023_07_17_17077199688_create_spt_spr_sex_table',	1),
(40,	'2023_07_17_2301291599_create_spt_spr_irp_table',	1),
(41,	'2023_07_17_2317291599_create_spt_spr_stan_txt_table',	1),
(42,	'2023_07_18_00177199688_create_spt_spr_irp_norm_table',	1),
(43,	'2023_07_18_00197199688_create_spt_spr_kveripo_norm_table',	1),
(44,	'2023_07_19_13267199077_create_spt_rezult_table',	1),
(45,	'2023_07_25_11369688_create_spt_kveripo_norm_table',	1),
(46,	'2023_07_25_113699688_create_spt_irp_norm_table',	1),
(47,	'2023_08_01_21553699688_create_spt_rezult_decode_table',	1),
(48,	'2023_08_12_1840_create_msk_oo_adress_extra_table',	1),
(49,	'2023_08_12_2252_create_spt_spr_access_status_table',	1),
(50,	'2023_08_19_115957_add_null_field_to_users',	2),
(51,	'2023_08_21_113_create_spt_prof_weeks_table',	2),
(52,	'2023_08_21_123_create_spt_prof_actions_type_table',	2),
(53,	'2023_08_21_123_create_spt_prof_themes_table',	2),
(54,	'2023_08_22_2252_create_spt_actions_table',	2),
(55,	'2023_08_22_2027_add_s8-10_to_users_type',	3),
(56,	'2023_08_22_12027_add_weeks_to_prof',	4),
(57,	'2023_08_23_000601_create_spt_spr_act_status_table',	4),
(58,	'2023_08_23_0026_add_spt_actions',	4),
(59,	'2023_08_23_2207_create_spt_check_status_table',	5),
(60,	'2024_08_23_0002_create_spt_prof_check_table',	6),
(61,	'2024_08_25_1818_create_spt_prof_check_list_table',	7),
(62,	'2023_08_28_1653_add_s11_to_user_type',	8),
(63,	'2023_08_29_203416_create_files_table',	9),
(64,	'2023_08_31_0033_add_access_to_doljn',	10),
(65,	'2023_09_04_2307_add_spt_spr_status_short',	11),
(66,	'2023_09_06_2252_create_spt_navigator_actions_table',	11),
(67,	'2023_09_07_0224_create_spt_prof_file_table',	11),
(68,	'2023_09_13_0030_add_2json_to_spt_navigator_actions',	11),
(69,	'2023_09_13_2356_updatedrop_spt_api_oo_table',	11),
(70,	'2023_09_13_2356_updatesadd_spt_api_oo_table',	11),
(71,	'2023_09_17_1752_create_spt_norma_daily_table',	11),
(72,	'2023_09_17_2307_add_spt_check_question',	11),
(73,	'2023_09_18_1715_updatesjson_spt_monitoring_table',	11),
(74,	'2023_09_24_1317_add_irp_rez_field_to_spt_spr_irp',	11),
(75,	'2023_09_24_24092399688_create_spt_rezult_decode_table',	12),
(76,	'2023_09_25_2155_add_links_to_spt_prof_weeks',	12),
(77,	'2023_10_02_2329_create_spt_rep_list_table',	12),
(78,	'2023_10_02_2333_create_spt_reports_table',	12),
(79,	'2023_10_08_1333_add_norms_to_spt_monitoring',	12),
(80,	'2023_10_08_1353_add_stat_to_spt_klass',	12),
(81,	'32023_09_18_17152_updatesjson_spt_monitoring_table',	12),
(82,	'2023_10_13_1925_create_spt_test_nuke_table',	13),
(83,	'2023_10_16_1610_add_F31_to_spt_reports',	13),
(84,	'2023_10_30_1844_create_spt_waters_table',	14),
(85,	'2023_11_03_24092399688_create_spt_rezult_decode1_table',	15),
(86,	'2023_11_19_1820_add_F33_to_spt_reports',	15),
(87,	'2023_11_20_0047_create_spt_rezult_decode2_table',	15),
(88,	'2023_11_27_2158_create_spt_reports_500_table',	16),
(89,	'2023_12_25_2132_add_r1-r5_to_spt_prof_check_list',	16),
(1,	'2014_10_12_000000_create_users_table',	1);

DROP TABLE IF EXISTS "password_resets";
CREATE TABLE "public"."password_resets" (
    "email" character varying(255) NOT NULL,
    "token" character varying(255) NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_at" timestamp(0)
) WITH (oids = false);

CREATE INDEX "password_resets_email_index" ON "public"."password_resets" USING btree ("email");

INSERT INTO "password_resets" ("email", "token", "created_at", "updated_at", "deleted_at") VALUES
('sautenkoda@edu.mos.ru',	'$2y$10$v9CkeC.jrruasKx8/KSDeuJhaeFm.HtXSrILX5vRdKtO2VQeOYu7K',	'2023-08-30 07:45:48',	NULL,	NULL);

DROP TABLE IF EXISTS "personal_access_tokens";
DROP SEQUENCE IF EXISTS personal_access_tokens_id_seq;
CREATE SEQUENCE personal_access_tokens_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 START 208 CACHE 1;

CREATE TABLE "public"."personal_access_tokens" (
    "id" bigint DEFAULT nextval('personal_access_tokens_id_seq') NOT NULL,
    "tokenable_type" character varying(255) NOT NULL,
    "tokenable_id" bigint NOT NULL,
    "name" character varying(255) NOT NULL,
    "token" character varying(64) NOT NULL,
    "abilities" text,
    "last_used_at" timestamp(0),
    "expires_at" timestamp(0),
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    CONSTRAINT "personal_access_tokens_pkey" PRIMARY KEY ("id"),
    CONSTRAINT "personal_access_tokens_token_unique" UNIQUE ("token")
) WITH (oids = false);

CREATE INDEX "personal_access_tokens_tokenable_type_tokenable_id_index" ON "public"."personal_access_tokens" USING btree ("tokenable_type", "tokenable_id");

INSERT INTO "personal_access_tokens" ("id", "tokenable_type", "tokenable_id", "name", "token", "abilities", "last_used_at", "expires_at", "created_at", "updated_at") VALUES
(1,	'App\Models\User',	1,	'Personal Access Token',	'f527b26fcc5001037b51a75e0c9a264e0fccad506cd36e14ead417d61af66131',	'["*"]',	NULL,	NULL,	'2023-08-15 16:52:12',	'2023-08-15 16:52:12'),
(2,	'App\Models\User',	1,	'Personal Access Token',	'9da7011b35a964ec1a26dd112fa155813835d32432fc0bd0e7e25479061c6862',	'["*"]',	NULL,	NULL,	'2023-08-15 17:05:01',	'2023-08-15 17:05:01'),
(3,	'App\Models\User',	1,	'Personal Access Token',	'99cacd0a00c3663230924ed8aa00a183e787327c8f3e68efb08ea579a6b6f7db',	'["*"]',	NULL,	NULL,	'2023-08-15 17:05:11',	'2023-08-15 17:05:11'),
(4,	'App\Models\User',	1,	'Personal Access Token',	'77cee4343d4928559757fee6f932943978fc8c1f9a64c01f998c3ec37e472e5c',	'["*"]',	NULL,	NULL,	'2023-08-15 17:05:13',	'2023-08-15 17:05:13'),
(5,	'App\Models\User',	1,	'Personal Access Token',	'1ca1d42333224a179fc69d3e7de7473fa9ef67fd3f9c8370de35f38e8d3a6c3c',	'["*"]',	NULL,	NULL,	'2023-08-15 17:05:15',	'2023-08-15 17:05:15'),
(6,	'App\Models\User',	1,	'Personal Access Token',	'c46bb368b96ca89d2a4af3471afce1a242eb1cf00b37e30c39124f894877fc11',	'["*"]',	NULL,	NULL,	'2023-08-15 17:05:17',	'2023-08-15 17:05:17'),
(7,	'App\Models\User',	1,	'Personal Access Token',	'3ae65c488b41418f2c4acd0ba809cc1f90c6b9239ab320359a55dc2e45f803ed',	'["*"]',	NULL,	NULL,	'2023-08-15 17:05:19',	'2023-08-15 17:05:19'),
(8,	'App\Models\User',	1,	'Personal Access Token',	'5d70f118a7ceed60240f7181d5edb5bbe903e4945cd6c37b2f3360bb41bfa621',	'["*"]',	NULL,	NULL,	'2023-08-15 17:05:20',	'2023-08-15 17:05:20'),
(9,	'App\Models\User',	1,	'Personal Access Token',	'0119ccfb7feec0cc88b56f0c6ed8bc713eff7a435a66cc597ddbc9bd024d0e55',	'["*"]',	NULL,	NULL,	'2023-08-15 17:09:37',	'2023-08-15 17:09:37'),
(10,	'App\Models\User',	1,	'Personal Access Token',	'7caae80cc518ac13304f3ccd3ae2eb3938188147d9c6ac4dc40ce77d5c91f8b1',	'["*"]',	NULL,	NULL,	'2023-08-15 17:12:18',	'2023-08-15 17:12:18'),
(11,	'App\Models\User',	1,	'Personal Access Token',	'd6e23c8342f2637628c577c415dae0a2b220d57bdb586c5b9a445ca9fd94238f',	'["*"]',	NULL,	NULL,	'2023-08-15 17:12:56',	'2023-08-15 17:12:56'),
(12,	'App\Models\User',	1,	'Personal Access Token',	'59d67861f72c1387d83007deeb4359ffaa81aa9680c46460fc3fe96345cbdf64',	'["*"]',	NULL,	NULL,	'2023-08-15 17:13:34',	'2023-08-15 17:13:34'),
(13,	'App\Models\User',	1,	'Personal Access Token',	'702592c91437a2322bd3baf60e5cf87e9d48d579397779ac0be55aa570021e21',	'["*"]',	NULL,	NULL,	'2023-08-15 17:14:01',	'2023-08-15 17:14:01'),
(14,	'App\Models\User',	1,	'Personal Access Token',	'8082b61a41b426fff9a02b22b22c63b0a645034480e47a395d1e0ce0e65b96be',	'["*"]',	NULL,	NULL,	'2023-08-15 17:14:32',	'2023-08-15 17:14:32'),
(15,	'App\Models\User',	1,	'Personal Access Token',	'41fc446725fd4ad0d0c5e41d91629d056c910f92c85b2d90325d36bf5ecd3b4e',	'["*"]',	NULL,	NULL,	'2023-08-15 17:33:46',	'2023-08-15 17:33:46'),
(16,	'App\Models\User',	1,	'Personal Access Token',	'53533937e3337d7388f547a2f12fbe4c4c815e5027ac5bd7bf1b98a34e429663',	'["*"]',	NULL,	NULL,	'2023-08-16 04:25:05',	'2023-08-16 04:25:05'),
(17,	'App\Models\User',	1,	'Personal Access Token',	'c6905827f02e8133c71569e8329420000031acb88b8f03b1deb430462160ee90',	'["*"]',	NULL,	NULL,	'2023-08-16 10:41:48',	'2023-08-16 10:41:48'),
(18,	'App\Models\User',	1,	'Personal Access Token',	'cf095e84afb77bd4f76178ae3bb7f808e13135a04ec3b90d6f046d118de6d802',	'["*"]',	NULL,	NULL,	'2023-08-16 11:24:32',	'2023-08-16 11:24:32'),
(19,	'App\Models\User',	1,	'Personal Access Token',	'31a3e2d097f527606018f3314906835dcce6078b8928f08aaa371eb4aa148e04',	'["*"]',	NULL,	NULL,	'2023-08-16 19:07:43',	'2023-08-16 19:07:43'),
(20,	'App\Models\User',	1,	'Personal Access Token',	'c82ca0860c2effa592429e5dc7344fe05faf1828736b0f7168ee8d4e65600fa9',	'["*"]',	NULL,	NULL,	'2023-08-17 05:01:16',	'2023-08-17 05:01:16'),
(21,	'App\Models\User',	1,	'Personal Access Token',	'4c454edfad538d04a82975fe8fdce60cf76c718d69b86e28c14cd10dbf33d5c8',	'["*"]',	NULL,	NULL,	'2023-08-17 05:07:02',	'2023-08-17 05:07:02'),
(22,	'App\Models\User',	1,	'Personal Access Token',	'f91d5e9547f12cfc59b50e87c50bb3f9bbd96f5b0b3fad1a0adda4e3e03e9712',	'["*"]',	NULL,	NULL,	'2023-08-17 05:45:57',	'2023-08-17 05:45:57'),
(23,	'App\Models\User',	1,	'Personal Access Token',	'b13bb7110c767e58dfef48e790590f9347944ca9e66965650e97544a3e575253',	'["*"]',	NULL,	NULL,	'2023-08-17 10:59:23',	'2023-08-17 10:59:23'),
(33,	'App\Models\User',	1,	'Personal Access Token',	'97de8625203cd8aa74ad5cb220ff0ff7fac33a51d88668ace7f353353b8fd77d',	'["*"]',	'2023-08-18 03:52:15',	NULL,	'2023-08-18 03:31:20',	'2023-08-18 03:52:15'),
(34,	'App\Models\User',	1,	'Personal Access Token',	'a7f12b6b6d046b0ecfb4111e188b26173594d2b83f7bedab55d5059d60cbece4',	'["*"]',	'2023-08-18 04:05:20',	NULL,	'2023-08-18 03:52:56',	'2023-08-18 04:05:20'),
(28,	'App\Models\User',	1,	'Personal Access Token',	'64cc78c8a4f9d8f4d4ae290508ab340977067a9ca667a87beea2ea2c012f3fdc',	'["*"]',	'2023-08-17 14:00:23',	NULL,	'2023-08-17 13:58:27',	'2023-08-17 14:00:23'),
(30,	'App\Models\User',	1,	'Personal Access Token',	'76677c92f0d58074a7df8baa1674ac7c65c06b60a13672e67ce131769c37f34d',	'["*"]',	'2023-08-17 14:31:51',	NULL,	'2023-08-17 14:26:37',	'2023-08-17 14:31:51'),
(31,	'App\Models\User',	1,	'Personal Access Token',	'6068a892475a9e5686a6e78516e1abc0b3c7c4f33064fed69dbe0b1e0bb1a568',	'["*"]',	NULL,	NULL,	'2023-08-17 14:45:01',	'2023-08-17 14:45:01'),
(24,	'App\Models\User',	1,	'Personal Access Token',	'661ea3ad9dc60d842592ece83620ffcf6b202e5029fc57c002ba7f9728356742',	'["*"]',	'2023-08-17 13:16:44',	NULL,	'2023-08-17 13:10:20',	'2023-08-17 13:16:44'),
(25,	'App\Models\User',	1,	'Personal Access Token',	'f71610350bd5a3202ec6d925c8c5ac611c3427a7c25f793095fd1ebfa76ee130',	'["*"]',	NULL,	NULL,	'2023-08-17 13:20:38',	'2023-08-17 13:20:38'),
(26,	'App\Models\User',	1,	'Personal Access Token',	'b25faf433773e7763aaa78f695d7848b2ee83c635d62ad766bde2c1282ef3c04',	'["*"]',	NULL,	NULL,	'2023-08-17 13:24:37',	'2023-08-17 13:24:37'),
(32,	'App\Models\User',	1,	'Personal Access Token',	'1fa7159c1d3352f8d2e0413c54853f48c93047d3b922f7ca1bb27388206da6fc',	'["*"]',	'2023-08-18 03:13:37',	NULL,	'2023-08-17 14:46:05',	'2023-08-18 03:13:37'),
(29,	'App\Models\User',	1,	'Personal Access Token',	'5c55bf4013c34a9a3c1a2a04681d48232f5f3a2a48dba09683f37a6d397db757',	'["*"]',	'2023-08-17 14:07:11',	NULL,	'2023-08-17 14:05:20',	'2023-08-17 14:07:11'),
(27,	'App\Models\User',	1,	'Personal Access Token',	'3d86b416e702610947b12972de5f4c3c24d74faee698ae06ffeec40aae76ce38',	'["*"]',	'2023-08-17 13:53:41',	NULL,	'2023-08-17 13:35:08',	'2023-08-17 13:53:41'),
(41,	'App\Models\User',	1,	'Personal Access Token',	'e57587387f7a6e547a8a54e096dc62e9df4f140d6b251e3df42116d0d530ca9a',	'["*"]',	'2023-08-21 10:14:37',	NULL,	'2023-08-21 10:12:27',	'2023-08-21 10:14:37'),
(35,	'App\Models\User',	1,	'Personal Access Token',	'045724ca4e31a951f5c5e21d9fd3384f07a807d6930fce15bbb613600acc4be7',	'["*"]',	'2023-08-21 06:06:28',	NULL,	'2023-08-18 04:08:21',	'2023-08-21 06:06:28'),
(37,	'App\Models\User',	1,	'Personal Access Token',	'df7e29b4c339f7e25b0f7c6662cc860bfa222130942e249aa6cf1378eb0c8838',	'["*"]',	'2023-08-21 08:46:30',	NULL,	'2023-08-21 08:30:52',	'2023-08-21 08:46:30'),
(38,	'App\Models\User',	1,	'Personal Access Token',	'9500a3c06f54bfe1a39d8cc2f8a8f6acbc931032c1346f87c1cd4e77fbf63cda',	'["*"]',	'2023-08-21 10:05:21',	NULL,	'2023-08-21 10:02:10',	'2023-08-21 10:05:21'),
(36,	'App\Models\User',	1,	'Personal Access Token',	'12226e4f83aca58fdbb940bcaede0e96fc3ce283a93e5f8ddbaf0554fcb252ee',	'["*"]',	'2023-08-21 08:30:40',	NULL,	'2023-08-21 06:59:54',	'2023-08-21 08:30:40'),
(40,	'App\Models\User',	1,	'Personal Access Token',	'cf48009806f2714a829f862b47ccc5bb88be07549173a34706ef850d36baa792',	'["*"]',	'2023-08-21 10:11:08',	NULL,	'2023-08-21 10:09:44',	'2023-08-21 10:11:08'),
(39,	'App\Models\User',	1,	'Personal Access Token',	'7a736438e01cc67fb09e4a8342412fb474fc68d44bfa4d9aabf60e02d3b2ec44',	'["*"]',	NULL,	NULL,	'2023-08-21 10:07:54',	'2023-08-21 10:07:54'),
(42,	'App\Models\User',	1,	'Personal Access Token',	'129b252f886253e2855324a4e169795ecd4e4ce48a6544c3c14dfdcade56a2e7',	'["*"]',	'2023-08-21 11:41:56',	NULL,	'2023-08-21 10:15:22',	'2023-08-21 11:41:56'),
(43,	'App\Models\User',	1,	'Personal Access Token',	'9d50c5d1f227d534bec6a13980f928c11c265588048c5b3f61e848da9de88726',	'["*"]',	NULL,	NULL,	'2023-08-21 14:06:00',	'2023-08-21 14:06:00'),
(44,	'App\Models\User',	1,	'Personal Access Token',	'e0a05b5f730c2b4a5404b86a8e677138744e5759b4576eb5e42c8c21bfb22968',	'["*"]',	NULL,	NULL,	'2023-08-21 14:18:38',	'2023-08-21 14:18:38'),
(45,	'App\Models\User',	1,	'Personal Access Token',	'2c8d1cb84bb93fc4d3607bc60aea4835366c786ce976f725227e03fd6c357535',	'["*"]',	NULL,	NULL,	'2023-08-21 14:26:05',	'2023-08-21 14:26:05'),
(46,	'App\Models\User',	1,	'Personal Access Token',	'72e7c4e180307a5eb40d7ea2428a72a60c46ed6da003e6b4ba159c593b263a15',	'["*"]',	NULL,	NULL,	'2023-08-21 15:12:20',	'2023-08-21 15:12:20'),
(47,	'App\Models\User',	1,	'Personal Access Token',	'e5ac3f7dfc1b18bc9b1d1de801014af2d8a3ed7108ee824eb88e1202e88f28c4',	'["*"]',	NULL,	NULL,	'2023-08-21 15:12:26',	'2023-08-21 15:12:26'),
(48,	'App\Models\User',	1,	'Personal Access Token',	'be28e16d191d2000b0aa40589e0d4cf127f285f16dddd564b019f55379017284',	'["*"]',	NULL,	NULL,	'2023-08-21 15:28:21',	'2023-08-21 15:28:21'),
(49,	'App\Models\User',	1,	'Personal Access Token',	'fc29422423bbb89f5399eab5ef5e2a7d001eeef2d8fc177878a56011edec0601',	'["*"]',	NULL,	NULL,	'2023-08-21 15:30:35',	'2023-08-21 15:30:35'),
(50,	'App\Models\User',	1,	'Personal Access Token',	'49d44e0adc9a62c25bfff37552fa8ac1c19cf9d1a04f3b16baad66872e09b327',	'["*"]',	NULL,	NULL,	'2023-08-21 15:32:29',	'2023-08-21 15:32:29'),
(148,	'App\Models\User',	1,	'Personal Access Token',	'b06c215d358d5498369bea7e9b3ad6ca977d380823d4f703abc6c9030fa1e8b7',	'["*"]',	NULL,	NULL,	'2024-05-13 18:13:40',	'2024-05-13 18:13:40'),
(150,	'App\Models\User',	1,	'Personal Access Token',	'e6dbd2377140c2ba8a2b0707d9632227835da8fd142c5e73454a50583d5ad9f1',	'["*"]',	'2024-05-13 18:48:05',	NULL,	'2024-05-13 18:48:04',	'2024-05-13 18:48:05'),
(141,	'App\Models\User',	1,	'Personal Access Token',	'd7bc4c4137f2ee0b81fe9df63f0a784bc9a138858b320cf6c3da87c72488b5db',	'["*"]',	'2024-04-25 18:25:27',	NULL,	'2024-04-24 21:41:53',	'2024-04-25 18:25:27'),
(151,	'App\Models\User',	1,	'Personal Access Token',	'234798e5dd31d46d7ab43eabecd8b934b0ad66215451147871fd2088731dd5f1',	'["*"]',	'2024-06-03 18:56:11',	NULL,	'2024-06-03 18:55:54',	'2024-06-03 18:56:11'),
(142,	'App\Models\User',	1,	'Personal Access Token',	'c253c7ce5e94b4f4c944f400a5cadd4ccfa38d0f7cd3d4f582008f7bc4de9baa',	'["*"]',	'2024-04-26 21:32:50',	NULL,	'2024-04-26 20:35:18',	'2024-04-26 21:32:50'),
(153,	'App\Models\User',	1,	'Personal Access Token',	'6262d1541032f8769722fe63b4d4e71c3dd3d9f9eaa30955ed50eb6f8456507b',	'["*"]',	'2024-06-07 13:39:49',	NULL,	'2024-06-07 13:39:48',	'2024-06-07 13:39:49'),
(143,	'App\Models\User',	1,	'Personal Access Token',	'624b178ebddde5c06c92503d5229aaf41ac6b75709b3aa9a14e0360c228fab3f',	'["*"]',	'2024-04-27 13:48:39',	NULL,	'2024-04-27 13:48:37',	'2024-04-27 13:48:39'),
(137,	'App\Models\User',	1,	'Personal Access Token',	'403d0b1708f37367688f6178d6e4c3d6f52c9adbded460be6d027a8ed774103d',	'["*"]',	'2024-01-25 11:52:38',	NULL,	'2024-01-25 10:27:49',	'2024-01-25 11:52:38'),
(156,	'App\Models\User',	16,	'Personal Access Token',	'4cf9b95f647955b55bc9890dc63d14aa808eb9e1c1b5d0f5bed34312f785529b',	'["*"]',	NULL,	NULL,	'2024-06-07 14:09:48',	'2024-06-07 14:09:48'),
(140,	'App\Models\User',	1,	'Personal Access Token',	'714e6991f1ee84ea31fa72a1bb87a03b81e6706427d1a79030485cd3602677a0',	'["*"]',	'2024-04-24 21:41:37',	NULL,	'2024-04-24 21:08:40',	'2024-04-24 21:41:37'),
(144,	'App\Models\User',	1,	'Personal Access Token',	'70204e7fbd23e33ef52ca318859b4f21a8627c62315bb12969541dc284ff88e6',	'["*"]',	NULL,	NULL,	'2024-05-02 11:56:22',	'2024-05-02 11:56:22'),
(159,	'App\Models\User',	26,	'Personal Access Token',	'c655b52b88ac190288d16934270043bb52e9ffb87ad62bcdeae91690e74c60c2',	'["*"]',	NULL,	NULL,	'2024-06-07 15:50:42',	'2024-06-07 15:50:42'),
(146,	'App\Models\User',	1,	'Personal Access Token',	'4349f83a7d77783e94f17889f2f650e17f90e9471c1bfcb510ab08742f79da98',	'["*"]',	NULL,	NULL,	'2024-05-03 17:47:45',	'2024-05-03 17:47:45'),
(160,	'App\Models\User',	26,	'Personal Access Token',	'97bd953c178c3ddbdebcdd1a763d0f889993142cf5c4355d0bbb7e967e6e46d5',	'["*"]',	NULL,	NULL,	'2024-06-07 15:50:42',	'2024-06-07 15:50:42'),
(161,	'App\Models\User',	27,	'Personal Access Token',	'ff94334de6f3e4b7cbe3a69508827336dfd4b7110b710f4c05de58fecd6bfccd',	'["*"]',	NULL,	NULL,	'2024-06-07 16:18:47',	'2024-06-07 16:18:47'),
(162,	'App\Models\User',	27,	'Personal Access Token',	'a1db67f14ea739b8e9ddd3d219b4534d8aa1b0f51f31c946d546544f9d7a6936',	'["*"]',	NULL,	NULL,	'2024-06-07 16:18:47',	'2024-06-07 16:18:47'),
(167,	'App\Models\User',	30,	'Personal Access Token',	'dde9f6a90303db871fe339d3bee4973d010935ee7a5876d9c399b102eef22e88',	'["*"]',	NULL,	NULL,	'2024-06-07 16:23:20',	'2024-06-07 16:23:20'),
(168,	'App\Models\User',	30,	'Personal Access Token',	'997a2789b999d690735015def08d61abc29da0ba7d194c53d3e2dd46e8e32693',	'["*"]',	NULL,	NULL,	'2024-06-07 16:23:20',	'2024-06-07 16:23:20'),
(145,	'App\Models\User',	1,	'Personal Access Token',	'1319694e197dfced728ebb022891382ea7bd25bd16deff810c3a281bb10f74d6',	'["*"]',	NULL,	NULL,	'2024-05-02 11:56:28',	'2024-05-02 11:56:28'),
(147,	'App\Models\User',	1,	'Personal Access Token',	'7bc11666afca1156fb2845c3e3211bec818ec0ac0dacf83567ce6457f2f26bc6',	'["*"]',	'2024-05-03 17:47:51',	NULL,	'2024-05-03 17:47:50',	'2024-05-03 17:47:51'),
(149,	'App\Models\User',	1,	'Personal Access Token',	'd9b68429030cd366004897c8a5b85c4e015379bcd5992fff9b0b04f721d65862',	'["*"]',	'2024-05-13 18:14:00',	NULL,	'2024-05-13 18:13:59',	'2024-05-13 18:14:00'),
(199,	'App\Models\User',	1,	'Personal Access Token',	'f42c3bbf5bf862bf6b5cd5286000cbb21f3be77f37042ba297bd8c20500d77dd',	'["*"]',	'2024-06-27 14:35:54',	NULL,	'2024-06-27 14:35:50',	'2024-06-27 14:35:54'),
(152,	'App\Models\User',	1,	'Personal Access Token',	'0c0f6d8f82509d7e689161240fe0c2dff5f8aa96390a9810bbec127888a9c07c',	'["*"]',	'2024-06-03 19:10:20',	NULL,	'2024-06-03 19:10:20',	'2024-06-03 19:10:20'),
(138,	'App\Models\User',	1,	'Personal Access Token',	'76b5ac265c8e9f2c530be7953b823f479e579dd42940b43ae7949f714fc2b79c',	'["*"]',	'2024-01-25 11:55:16',	NULL,	'2024-01-25 11:52:51',	'2024-01-25 11:55:16'),
(154,	'App\Models\User',	1,	'Personal Access Token',	'a1eceebf62b35808b932f5e794ce9c85aa3d6a95dd8199e19ee1b0fdf53ed8b8',	'["*"]',	'2024-06-07 13:40:20',	NULL,	'2024-06-07 13:40:20',	'2024-06-07 13:40:20'),
(157,	'App\Models\User',	17,	'Personal Access Token',	'60a8f56139a2cf89b43e667a8867cf3e603251dfe978af3b9a618686653d0c92',	'["*"]',	NULL,	NULL,	'2024-06-07 14:30:41',	'2024-06-07 14:30:41'),
(163,	'App\Models\User',	28,	'Personal Access Token',	'702fc862a292cf151e1d3c015b48b3a9aeb31d05cba536fbb254f5f3c51d1454',	'["*"]',	NULL,	NULL,	'2024-06-07 16:20:59',	'2024-06-07 16:20:59'),
(164,	'App\Models\User',	28,	'Personal Access Token',	'1af64e0481b9ab7ddbffe9648cc73bff6f4bd64f6dea6b2a0a6b9357c1882e20',	'["*"]',	NULL,	NULL,	'2024-06-07 16:20:59',	'2024-06-07 16:20:59'),
(169,	'App\Models\User',	31,	'Personal Access Token',	'6eb9ecfc0b2a81705a299916f3f7280bf920d26bed41b39ec7bc61d53d80b772',	'["*"]',	NULL,	NULL,	'2024-06-07 16:25:31',	'2024-06-07 16:25:31'),
(170,	'App\Models\User',	31,	'Personal Access Token',	'36be5963742eb19e9452c9d9f6428e8f5526458db033955f7d815938e88bf120',	'["*"]',	NULL,	NULL,	'2024-06-07 16:25:31',	'2024-06-07 16:25:31'),
(173,	'App\Models\User',	1,	'Personal Access Token',	'4796f738d971bcf29409a037f87794fa4a1f56ba481804dbe1e819c9088a5e35',	'["*"]',	NULL,	NULL,	'2024-06-07 16:59:16',	'2024-06-07 16:59:16'),
(176,	'App\Models\User',	1,	'Personal Access Token',	'c39285d9f72e1e8cdbfa9a805b57d9dcd37f15003327fdf68eb2d48e64f17556',	'["*"]',	'2024-06-07 17:54:01',	NULL,	'2024-06-07 17:54:00',	'2024-06-07 17:54:01'),
(178,	'App\Models\User',	1,	'Personal Access Token',	'cc0c00bfc8ffb62acd83b6332512d741bbca9374b127dda0b2b85b946d983169',	'["*"]',	'2024-06-07 18:06:15',	NULL,	'2024-06-07 18:06:14',	'2024-06-07 18:06:15'),
(184,	'App\Models\User',	1,	'Personal Access Token',	'e3535a72c133b5343c10e9db8395d610b2868b75f82ebe978b0684f10cd25411',	'["*"]',	'2024-06-26 11:43:03',	NULL,	'2024-06-26 11:43:02',	'2024-06-26 11:43:03'),
(187,	'App\Models\User',	1,	'Personal Access Token',	'7207ff9ac54fb15e000ba1ac93208beb3de1d7a98aba35635cc388bfe932bd96',	'["*"]',	'2024-06-26 19:44:26',	NULL,	'2024-06-26 19:43:55',	'2024-06-26 19:44:26'),
(208,	'App\Models\User',	1,	'Personal Access Token',	'404f6e55986f7b998e0505f56222eef284badeae604eceb843715302fbf4f6f0',	'["*"]',	'2024-07-03 10:56:44',	NULL,	'2024-07-03 10:17:23',	'2024-07-03 10:56:44'),
(189,	'App\Models\User',	1,	'Personal Access Token',	'5f39d92f7d9e6c4eeb796abaaf7a162182891fe618c796bdfdc0a5536c1287bb',	'["*"]',	'2024-06-27 12:20:43',	NULL,	'2024-06-27 12:19:40',	'2024-06-27 12:20:43'),
(191,	'App\Models\User',	1,	'Personal Access Token',	'5f389fbd97744fc8644e8a40590c6e9c456e010c034106845193ebed9e969b40',	'["*"]',	NULL,	NULL,	'2024-06-27 13:49:13',	'2024-06-27 13:49:13'),
(193,	'App\Models\User',	1,	'Personal Access Token',	'caf0cdc7d68a2eb0471a5ec2e880a4c5be9dc6bdf4b3d6957f5b62778207468f',	'["*"]',	NULL,	NULL,	'2024-06-27 13:49:32',	'2024-06-27 13:49:32'),
(195,	'App\Models\User',	1,	'Personal Access Token',	'8ae4963e80457773a329bfa26235754f816b1d6a9677dd2badc273d9c440d5e4',	'["*"]',	NULL,	NULL,	'2024-06-27 13:52:35',	'2024-06-27 13:52:35'),
(197,	'App\Models\User',	1,	'Personal Access Token',	'07bb8752730a2d39083cd66c18e949975429379549355de6917022afb7352210',	'["*"]',	NULL,	NULL,	'2024-06-27 13:53:49',	'2024-06-27 13:53:49'),
(202,	'App\Models\User',	1,	'Personal Access Token',	'419a29a491ebb32caf1454ada1fafb45567de25a2dae2f69f8d02ed524ae50f0',	'["*"]',	'2024-07-02 19:57:22',	NULL,	'2024-07-02 19:30:13',	'2024-07-02 19:57:22'),
(204,	'App\Models\User',	1,	'Personal Access Token',	'cfeb9f1b42e5d797270551346f108af745b6d43ca16a1634fa6bd087cf34a620',	'["*"]',	'2024-07-03 09:27:40',	NULL,	'2024-07-03 08:40:33',	'2024-07-03 09:27:40'),
(206,	'App\Models\User',	1,	'Personal Access Token',	'7224c63edfad169e91df5e3eadcaf69314c9120a89f9664b416888ad9d2189cf',	'["*"]',	'2024-07-03 10:14:29',	NULL,	'2024-07-03 09:43:50',	'2024-07-03 10:14:29'),
(136,	'App\Models\User',	1,	'Personal Access Token',	'2ffc2d3a0344eef2fa2c8a5f269bcf8a0081095c6f6eb3bfb214458d4d109eab',	'["*"]',	NULL,	NULL,	'2024-01-25 10:26:54',	'2024-01-25 10:26:54'),
(185,	'App\Models\User',	1,	'Personal Access Token',	'd86eddcf0c8d0cf47a0ea2d17de19f31d0e5655951867e0fa68935d97866fe43',	'["*"]',	'2024-06-26 16:32:57',	NULL,	'2024-06-26 12:32:00',	'2024-06-26 16:32:57'),
(186,	'App\Models\User',	1,	'Personal Access Token',	'e24fb37356be2b594290f3c848fc29ed4b3768587a726e41a2004a96bf2f770b',	'["*"]',	NULL,	NULL,	'2024-06-26 18:26:14',	'2024-06-26 18:26:14'),
(188,	'App\Models\User',	1,	'Personal Access Token',	'44e4c3262d10de07f91e3b3ff6a37702889d38d79197561faa2803e26fbc4cdf',	'["*"]',	NULL,	NULL,	'2024-06-27 09:42:24',	'2024-06-27 09:42:24'),
(190,	'App\Models\User',	1,	'Personal Access Token',	'76fc8ce34a8e22e2f49e6a524e359d2f9afa47b56ae4c3d4cd55f57f8de11548',	'["*"]',	NULL,	NULL,	'2024-06-27 13:48:39',	'2024-06-27 13:48:39'),
(192,	'App\Models\User',	1,	'Personal Access Token',	'52e246c899d2bf6e7c5d72071d5fbfb4bd37c20c374106b2996142d8cf47ad70',	'["*"]',	NULL,	NULL,	'2024-06-27 13:49:15',	'2024-06-27 13:49:15'),
(194,	'App\Models\User',	1,	'Personal Access Token',	'bd489d0cd36b6073c39c197c2807a6b3d3bad1c53d8cea33a537612638e6e5f9',	'["*"]',	NULL,	NULL,	'2024-06-27 13:51:36',	'2024-06-27 13:51:36'),
(196,	'App\Models\User',	1,	'Personal Access Token',	'77b8b7e0aac36784149fb1aa47b2911f8f050e8483dc03a17fede3bcc632e932',	'["*"]',	NULL,	NULL,	'2024-06-27 13:53:43',	'2024-06-27 13:53:43'),
(198,	'App\Models\User',	1,	'Personal Access Token',	'f0d3d261da7e1c9bc026e69bec468dbacf08b46cc14f8033fd5d9ca3744eb372',	'["*"]',	'2024-06-27 14:31:49',	NULL,	'2024-06-27 14:31:48',	'2024-06-27 14:31:49'),
(203,	'App\Models\User',	1,	'Personal Access Token',	'ee52cbbe73d35258ed2405ed3c03e0fcd5be07e1b64e6e86c10cf75106750a3f',	'["*"]',	'2024-07-03 08:15:35',	NULL,	'2024-07-02 20:45:57',	'2024-07-03 08:15:35'),
(139,	'App\Models\User',	1,	'Personal Access Token',	'9be04c745718992d3ac1d33a9d47f1147099f35be575fe6f0d76ae0a9d1125c7',	'["*"]',	'2024-04-19 10:32:55',	NULL,	'2024-01-25 11:59:00',	'2024-04-19 10:32:55'),
(155,	'App\Models\User',	15,	'Personal Access Token',	'9480e313d4b49e7dc49e572fcad3f25a01dd7028d9d90a0b47468fd503a49196',	'["*"]',	NULL,	NULL,	'2024-06-07 14:03:12',	'2024-06-07 14:03:12'),
(158,	'App\Models\User',	23,	'Personal Access Token',	'2f888c4507dc7841f2790332b263966252f2a0d5b1a1d3e2373930eeffdfe261',	'["*"]',	NULL,	NULL,	'2024-06-07 14:40:26',	'2024-06-07 14:40:26'),
(165,	'App\Models\User',	29,	'Personal Access Token',	'baee493844c2e1eb962b9e612ac9de487f734db4a2f51ed20fc32e9877d905c4',	'["*"]',	NULL,	NULL,	'2024-06-07 16:22:03',	'2024-06-07 16:22:03'),
(166,	'App\Models\User',	29,	'Personal Access Token',	'3d0bb6a4e016a12febccc96bbeaffdb2f855ae4755c5976b508d3e33287ea0d8',	'["*"]',	NULL,	NULL,	'2024-06-07 16:22:03',	'2024-06-07 16:22:03'),
(171,	'App\Models\User',	32,	'Personal Access Token',	'561d9344a7ce7fb3fdaeeb10a6cbd52e3cbd80ae2f5d3414ca084b9770567b5c',	'["*"]',	NULL,	NULL,	'2024-06-07 16:27:24',	'2024-06-07 16:27:24'),
(172,	'App\Models\User',	32,	'Personal Access Token',	'483c6e8244e4d1e5ef3dbefde1c372511114e18fe31e227302da2e83148659d6',	'["*"]',	NULL,	NULL,	'2024-06-07 16:27:24',	'2024-06-07 16:27:24'),
(174,	'App\Models\User',	35,	'Personal Access Token',	'26eac2b17632f8bd6b69b912fa4748fbed7607398591607277561ed1df21c4d0',	'["*"]',	NULL,	NULL,	'2024-06-07 17:04:06',	'2024-06-07 17:04:06'),
(175,	'App\Models\User',	35,	'Personal Access Token',	'ca3ca4c299eaaec47837a9aa3dea840484768baf796bbf38aedcd9d367845cca',	'["*"]',	NULL,	NULL,	'2024-06-07 17:04:06',	'2024-06-07 17:04:06'),
(177,	'App\Models\User',	36,	'Personal Access Token',	'0a79dcd12e482fb9311e2bf7363923b7a7386e184a9521a9a6ee58a07bffc71b',	'["*"]',	NULL,	NULL,	'2024-06-07 17:54:45',	'2024-06-07 17:54:45'),
(179,	'App\Models\User',	37,	'Personal Access Token',	'691d3ba6106024aa07b9ae876d498a5c520205dfcd03db0a8a8d7a64912f4e24',	'["*"]',	NULL,	NULL,	'2024-06-10 12:31:39',	'2024-06-10 12:31:39'),
(180,	'App\Models\User',	37,	'Personal Access Token',	'23f8c8f9a1e29a68525d604acffa3dc4efe77937e5c43052d3e737f47ea0a718',	'["*"]',	NULL,	NULL,	'2024-06-10 12:31:39',	'2024-06-10 12:31:39'),
(181,	'App\Models\User',	38,	'Personal Access Token',	'e29b5eaeb3136b789fa79c0fa08506c5433c4ad9c4ded32bc686f8224e4377ab',	'["*"]',	NULL,	NULL,	'2024-06-10 14:25:12',	'2024-06-10 14:25:12'),
(182,	'App\Models\User',	38,	'Personal Access Token',	'fbf53f84f2b5d7c9b858c9186da6946ed5578b186393c44a969954e2c21024b5',	'["*"]',	NULL,	NULL,	'2024-06-10 14:25:12',	'2024-06-10 14:25:12'),
(183,	'App\Models\User',	1,	'Personal Access Token',	'a9f1c9814e7c7ee602b6b9cae96ad6d46a65a2ea56c15143f98c68e2598b2000',	'["*"]',	'2024-06-26 11:30:10',	NULL,	'2024-06-26 11:30:09',	'2024-06-26 11:30:10'),
(200,	'App\Models\User',	1,	'Personal Access Token',	'f1cf105b5326e3509db7102431578e17b97f1e1b766d6e831de89acd3aa5458b',	'["*"]',	'2024-06-27 15:42:11',	NULL,	'2024-06-27 15:42:08',	'2024-06-27 15:42:11'),
(201,	'App\Models\User',	1,	'Personal Access Token',	'78b715f31ad5c292b3c56f2b3a1b26844a77587c31ee99d2f6b663e7670f994c',	'["*"]',	NULL,	NULL,	'2024-07-02 19:30:05',	'2024-07-02 19:30:05'),
(205,	'App\Models\User',	1,	'Personal Access Token',	'20cd13f0963de5bc2f901e64c034e285f5d6bc7bbff032d8abccda9519ffe68f',	'["*"]',	'2024-07-03 09:39:05',	NULL,	'2024-07-03 09:39:04',	'2024-07-03 09:39:05'),
(207,	'App\Models\User',	1,	'Personal Access Token',	'6c2446d32a0802ef37e3ffacb812c7b7563ace6bb111df6e6cfd91c363668aa8',	'["*"]',	'2024-07-03 10:16:03',	NULL,	'2024-07-03 10:16:03',	'2024-07-03 10:16:03');

DROP TABLE IF EXISTS "spt_access";
DROP SEQUENCE IF EXISTS spt_access_spt_access_id_seq;
CREATE SEQUENCE spt_access_spt_access_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."spt_access" (
    "spt_access_id" bigint DEFAULT nextval('spt_access_spt_access_id_seq') NOT NULL,
    "spt_access_name" character varying(100) DEFAULT 'NULL',
    "spt_access_post1" character varying(100) DEFAULT 'NULL',
    "spt_access_date" timestamp(0),
    "spt_access_phone" character varying(100) DEFAULT 'NULL',
    "spt_access_oo_id" integer,
    "spt_access_user_id" integer,
    "spt_access_oo_not" character varying(150) DEFAULT 'NULL',
    "spt_access_email" character varying(60) DEFAULT 'NULL',
    "spt_access_agreement" character varying(20) DEFAULT 'NULL',
    "spt_access_comment" character varying(500) DEFAULT 'NULL',
    "spt_access_file_name" character varying(200) DEFAULT 'NULL',
    "spt_access_ip" character varying(200) DEFAULT 'NULL',
    "spt_access_file" smallint,
    "spt_access_status" integer DEFAULT '1',
    "spt_access_unic" character varying(50) DEFAULT 'NULL',
    "spt_access_confirm" character varying(10) DEFAULT '0',
    "spt_access_rez" smallint DEFAULT '0',
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_at" timestamp(0),
    "spt_access_post" integer DEFAULT '0',
    CONSTRAINT "spt_access_pkey" PRIMARY KEY ("spt_access_id")
) WITH (oids = false);

INSERT INTO "spt_access" ("spt_access_id", "spt_access_name", "spt_access_post1", "spt_access_date", "spt_access_phone", "spt_access_oo_id", "spt_access_user_id", "spt_access_oo_not", "spt_access_email", "spt_access_agreement", "spt_access_comment", "spt_access_file_name", "spt_access_ip", "spt_access_file", "spt_access_status", "spt_access_unic", "spt_access_confirm", "spt_access_rez", "created_at", "updated_at", "deleted_at", "spt_access_post") VALUES
(1,	'вап авп',	'вап вап',	'2023-08-21 06:19:38',	'5464564565',	NULL,	NULL,	'NULL',	'dsfds@sdf.dfg',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:19:38',	'2023-08-21 06:19:38',	NULL,	0),
(2,	'выа вап',	'вап в',	'2023-08-21 06:23:38',	'8888',	NULL,	NULL,	'NULL',	'sdf@df.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:23:38',	'2023-08-21 06:23:38',	NULL,	0),
(3,	'выаы аывп',	'вап вп',	'2023-08-21 06:25:27',	'46545645',	NULL,	NULL,	'NULL',	'dfsdf@dsf.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:25:27',	'2023-08-21 06:25:27',	NULL,	0),
(4,	'выаы аывп',	'вап вп',	'2023-08-21 06:25:35',	'46545645',	NULL,	NULL,	'NULL',	'dfsdf@dsf.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:25:35',	'2023-08-21 06:25:35',	NULL,	0),
(5,	'вап  вап',	'вап вап',	'2023-08-21 06:26:06',	'88888',	NULL,	NULL,	'NULL',	'dfsdf@dsf.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:26:06',	'2023-08-21 06:26:06',	NULL,	0),
(6,	'ап вп ва',	'вапавпв ва',	'2023-08-21 06:27:24',	'786876',	NULL,	NULL,	'NULL',	'xcv@ddf.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:27:24',	'2023-08-21 06:27:24',	NULL,	0),
(7,	'ап вп ва',	'вапавпв ва',	'2023-08-21 06:27:28',	'786876',	NULL,	NULL,	'NULL',	'xcv@ddf.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:27:28',	'2023-08-21 06:27:28',	NULL,	0),
(8,	'вап ва',	'смис м и',	'2023-08-21 06:28:15',	'88888',	NULL,	NULL,	'NULL',	'xfdgvxv@fdsg.dfg',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:28:15',	'2023-08-21 06:28:15',	NULL,	0),
(9,	'чавпа',	'ап',	'2023-08-21 06:29:06',	'555',	NULL,	NULL,	'NULL',	'dsfs@df.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:29:06',	'2023-08-21 06:29:06',	NULL,	0),
(10,	'чавпа',	'ап',	'2023-08-21 06:29:09',	'555',	NULL,	NULL,	'NULL',	'dsfs@df.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:29:09',	'2023-08-21 06:29:09',	NULL,	0),
(11,	'авпвп',	'пва',	'2023-08-21 06:53:03',	'546546456546',	NULL,	NULL,	'NULL',	'sdfsdf@sdf.ff',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:53:03',	'2023-08-21 06:53:03',	NULL,	0),
(12,	'авпвп',	'пва',	'2023-08-21 06:53:18',	'546546456546',	NULL,	NULL,	'NULL',	'sdfsdf@sdf.ff',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:53:18',	'2023-08-21 06:53:18',	NULL,	0),
(13,	'ачса',	'чсм',	'2023-08-21 06:54:28',	'666666',	NULL,	NULL,	'NULL',	'sdfsf@sdf.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:54:28',	'2023-08-21 06:54:28',	NULL,	0),
(14,	'аыпав вап',	'вапв вап',	'2023-08-21 06:55:28',	'55555',	NULL,	NULL,	'NULL',	'sdf@sdf.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:55:28',	'2023-08-21 06:55:28',	NULL,	0),
(15,	'ыва ва',	'вапв',	'2023-08-21 06:59:07',	'777',	NULL,	NULL,	'NULL',	'dsfdsf@hh.fdg',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:59:07',	'2023-08-21 06:59:07',	NULL,	0),
(16,	'вапав ва',	'вап',	'2023-08-21 06:59:45',	'55555',	NULL,	NULL,	'NULL',	'dsfdsf@hh.fdg',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 06:59:45',	'2023-08-21 06:59:45',	NULL,	0),
(17,	'пчап',	'чпчсм',	'2023-08-21 09:53:09',	'54657',	NULL,	NULL,	'NULL',	'zdfdf@sdf.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 09:53:09',	'2023-08-21 09:53:09',	NULL,	0),
(18,	'ываыва',	'выавыа',	'2023-08-21 10:01:49',	'6765765',	NULL,	NULL,	'NULL',	'SDF@dsf.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 10:01:49',	'2023-08-21 10:01:49',	NULL,	0),
(19,	'апр',	'апр',	'2023-08-21 10:06:39',	'8888888',	NULL,	NULL,	'NULL',	'dfd@df.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 10:06:39',	'2023-08-21 10:06:39',	NULL,	0),
(20,	'вап',	'вап',	'2023-08-21 10:09:29',	'88888',	NULL,	NULL,	'NULL',	'dsf@sdf.dsf',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 10:09:29',	'2023-08-21 10:09:29',	NULL,	0),
(21,	'ШШШШШШШ',	'ШШШШШШШ',	'2023-08-21 10:12:15',	NULL,	NULL,	NULL,	NULL,	'Dsfsdf@dsf.df',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 10:12:15',	'2023-08-21 10:14:37',	NULL,	0),
(22,	'вав',	'вапавп',	'2023-08-21 10:15:12',	'54654657567',	1955,	NULL,	'NULL',	'dxvxcv@sdf.fd',	NULL,	'NULL',	'NULL',	'192.168.16.1',	NULL,	1,	'0',	'0',	0,	'2023-08-21 10:15:12',	'2023-08-21 10:15:12',	NULL,	0),
(23,	'апр',	'4',	'2023-08-28 12:17:10',	'76868768768',	1955,	NULL,	'NULL',	'dfghf@hj.ghgh',	NULL,	'NULL',	'NULL',	'172.20.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-28 12:17:10',	'2023-08-28 12:17:10',	NULL,	0),
(24,	'мт мит',	'4',	'2023-08-28 13:58:30',	'676576578',	655,	NULL,	'NULL',	'dsf@fgh.jhd',	NULL,	'NULL',	'NULL',	'172.20.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-28 13:58:30',	'2023-08-28 13:58:30',	NULL,	0),
(25,	'вап п',	'3',	'2023-08-29 08:33:25',	'657657657',	1955,	NULL,	'NULL',	'sdfsdf@dfg.fg',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 08:33:25',	'2023-08-29 08:33:25',	NULL,	0),
(26,	'вапв вп',	'4',	'2023-08-29 08:34:04',	'66666',	1955,	NULL,	'NULL',	'sdfgfdg@sdf.fg',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 08:34:04',	'2023-08-29 08:34:04',	NULL,	0),
(27,	'ваы ыва',	'3',	'2023-08-29 10:16:19',	'565',	655,	NULL,	'NULL',	'xcffg@drgh.kjml',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:16:19',	'2023-08-29 10:16:19',	NULL,	0),
(28,	'авп вап',	'3',	'2023-08-29 10:21:08',	'555',	1015,	NULL,	'NULL',	'ff@sdf.hgj',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:21:08',	'2023-08-29 10:21:08',	NULL,	0),
(29,	'авп вап',	'3',	'2023-08-29 10:22:35',	'555',	1015,	NULL,	'NULL',	'ff@sdf.hgj',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:22:35',	'2023-08-29 10:22:35',	NULL,	0),
(30,	'вапавп',	'4',	'2023-08-29 10:25:21',	'666666',	1955,	NULL,	'NULL',	'fdg@dfgm.dfg',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:25:21',	'2023-08-29 10:25:21',	NULL,	0),
(31,	'вапавп',	'4',	'2023-08-29 10:28:16',	'666666',	1955,	NULL,	'NULL',	'fdg@dfgm.dfg',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:28:16',	'2023-08-29 10:28:16',	NULL,	0),
(32,	'вапва',	'4',	'2023-08-29 10:29:24',	'5555',	1955,	NULL,	'NULL',	'dsfdsf@fdgfg.gg',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:29:24',	'2023-08-29 10:29:24',	NULL,	0),
(33,	'пеар',	'5',	'2023-08-29 10:33:03',	'66666',	1955,	NULL,	'NULL',	'sautenkoda@edu.mos.ru',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:33:03',	'2023-08-29 10:33:03',	NULL,	0),
(34,	'вапввап',	'4',	'2023-08-29 10:35:30',	'66666',	2342,	NULL,	'NULL',	'fdg@fg.fg',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:35:30',	'2023-08-29 10:35:30',	NULL,	0),
(35,	'аыыва',	'5',	'2023-08-29 10:37:39',	'66666666',	1955,	NULL,	'NULL',	'dsfdsf@fdgfg.gg',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:37:39',	'2023-08-29 10:37:39',	NULL,	0),
(36,	'выва ываыв',	'3',	'2023-08-29 10:43:21',	'66666666',	1955,	NULL,	'NULL',	'dsfg@fdg.gg',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:43:21',	'2023-08-29 10:43:21',	NULL,	0),
(37,	'авп вап',	'5',	'2023-08-29 10:44:22',	'55555',	1955,	NULL,	'NULL',	'dsfdsf@fdgfg.gg',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:44:22',	'2023-08-29 10:44:22',	NULL,	0),
(38,	'авпвап',	'5',	'2023-08-29 10:46:18',	'6666',	1955,	NULL,	'NULL',	'fgfdg@dsgfgh.fgf',	NULL,	'NULL',	'NULL',	'172.21.0.1',	NULL,	1,	'0',	'0',	0,	'2023-08-29 10:46:18',	'2023-08-29 10:46:18',	NULL,	0);

DROP TABLE IF EXISTS "spt_login";
DROP SEQUENCE IF EXISTS spt_login_id_login_seq;
CREATE SEQUENCE spt_login_id_login_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 START 53 CACHE 1;

CREATE TABLE "public"."spt_login" (
    "id_user_log" integer NOT NULL,
    "time_login" timestamp(0) NOT NULL,
    "user_name" character varying(100) DEFAULT 'NULL',
    "session" character varying(255) DEFAULT 'NULL',
    "IP_adr" text DEFAULT 'NULL',
    "login_log" character varying(100) DEFAULT 'NULL',
    "passwd_log" character varying(50) DEFAULT 'NULL',
    "block_log" character varying(50) DEFAULT 'NULL',
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_at" timestamp(0),
    "id_login" bigint DEFAULT nextval('spt_login_id_login_seq') NOT NULL,
    CONSTRAINT "spt_login_pkey" PRIMARY KEY ("id_login")
) WITH (oids = false);

INSERT INTO "spt_login" ("id_user_log", "time_login", "user_name", "session", "IP_adr", "login_log", "passwd_log", "block_log", "created_at", "updated_at", "deleted_at", "id_login") VALUES
(1,	'2024-01-25 10:27:49',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-01-25 10:27:49',	'2024-01-25 10:27:49',	NULL,	4),
(1,	'2024-01-25 11:52:51',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-01-25 11:52:51',	'2024-01-25 11:52:51',	NULL,	5),
(0,	'2024-01-25 11:57:14',	'Ошибка',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'87654321',	'NULL',	'2024-01-25 11:57:14',	'2024-01-25 11:57:14',	NULL,	6),
(1,	'2024-01-25 11:59:00',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-01-25 11:59:00',	'2024-01-25 11:59:00',	NULL,	7),
(1,	'2024-04-24 21:08:40',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-04-24 21:08:40',	'2024-04-24 21:08:40',	NULL,	8),
(1,	'2024-04-24 21:41:53',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-04-24 21:41:53',	'2024-04-24 21:41:53',	NULL,	9),
(1,	'2024-04-26 20:35:18',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-04-26 20:35:18',	'2024-04-26 20:35:18',	NULL,	10),
(1,	'2024-04-27 13:48:37',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-04-27 13:48:37',	'2024-04-27 13:48:37',	NULL,	11),
(1,	'2024-05-02 11:56:22',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-05-02 11:56:22',	'2024-05-02 11:56:22',	NULL,	12),
(1,	'2024-05-02 11:56:28',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-05-02 11:56:28',	'2024-05-02 11:56:28',	NULL,	13),
(1,	'2024-05-03 17:47:45',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-05-03 17:47:45',	'2024-05-03 17:47:45',	NULL,	14),
(1,	'2024-05-03 17:47:50',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-05-03 17:47:50',	'2024-05-03 17:47:50',	NULL,	15),
(1,	'2024-05-13 18:13:40',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-05-13 18:13:40',	'2024-05-13 18:13:40',	NULL,	16),
(1,	'2024-05-13 18:13:59',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-05-13 18:13:59',	'2024-05-13 18:13:59',	NULL,	17),
(1,	'2024-05-13 18:48:04',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-05-13 18:48:04',	'2024-05-13 18:48:04',	NULL,	18),
(1,	'2024-06-03 18:55:54',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-03 18:55:54',	'2024-06-03 18:55:54',	NULL,	19),
(1,	'2024-06-03 19:10:20',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-03 19:10:20',	'2024-06-03 19:10:20',	NULL,	20),
(1,	'2024-06-07 13:39:48',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-07 13:39:48',	'2024-06-07 13:39:48',	NULL,	21),
(1,	'2024-06-07 13:40:20',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-07 13:40:20',	'2024-06-07 13:40:20',	NULL,	22),
(26,	'2024-06-07 15:50:42',	'вапвапва',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.rusdfdsf',	'correct',	'0',	'2024-06-07 15:50:42',	'2024-06-07 15:50:42',	NULL,	23),
(27,	'2024-06-07 16:18:47',	'авпавп',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.rudgfdg',	'correct',	'0',	'2024-06-07 16:18:47',	'2024-06-07 16:18:47',	NULL,	24),
(28,	'2024-06-07 16:20:59',	'вапвп',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.rurfgf',	'correct',	'0',	'2024-06-07 16:20:59',	'2024-06-07 16:20:59',	NULL,	25),
(29,	'2024-06-07 16:22:03',	'чвапвп',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.rudfgfdg',	'correct',	'0',	'2024-06-07 16:22:03',	'2024-06-07 16:22:03',	NULL,	26),
(30,	'2024-06-07 16:23:20',	'выавыа',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.rfdgdfg',	'correct',	'0',	'2024-06-07 16:23:20',	'2024-06-07 16:23:20',	NULL,	27),
(31,	'2024-06-07 16:25:31',	'нгопоп',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.rujgbgjb',	'correct',	'0',	'2024-06-07 16:25:31',	'2024-06-07 16:25:31',	NULL,	28),
(32,	'2024-06-07 16:27:24',	'выапвп',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.rudfg',	'correct',	'0',	'2024-06-07 16:27:24',	'2024-06-07 16:27:24',	NULL,	29),
(1,	'2024-06-07 16:59:16',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-07 16:59:16',	'2024-06-07 16:59:16',	NULL,	30),
(35,	'2024-06-07 17:04:06',	'выаапвп',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.rudfgf',	'correct',	'0',	'2024-06-07 17:04:06',	'2024-06-07 17:04:06',	NULL,	31),
(1,	'2024-06-07 17:54:00',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-07 17:54:00',	'2024-06-07 17:54:00',	NULL,	32),
(1,	'2024-06-07 18:06:14',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-07 18:06:14',	'2024-06-07 18:06:14',	NULL,	33),
(37,	'2024-06-10 12:31:39',	'вапавп',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.rudfg',	'correct',	'0',	'2024-06-10 12:31:39',	'2024-06-10 12:31:39',	NULL,	34),
(38,	'2024-06-10 14:25:12',	'свыпваып',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.rufdgdfgd',	'correct',	'0',	'2024-06-10 14:25:12',	'2024-06-10 14:25:12',	NULL,	35),
(1,	'2024-06-26 11:30:09',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-26 11:30:09',	'2024-06-26 11:30:09',	NULL,	36),
(1,	'2024-06-26 11:43:02',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-26 11:43:02',	'2024-06-26 11:43:02',	NULL,	37),
(1,	'2024-06-26 12:32:00',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-26 12:32:00',	'2024-06-26 12:32:00',	NULL,	38),
(1,	'2024-06-26 18:26:14',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-26 18:26:14',	'2024-06-26 18:26:14',	NULL,	39),
(1,	'2024-06-26 19:43:55',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-26 19:43:55',	'2024-06-26 19:43:55',	NULL,	40),
(1,	'2024-06-27 09:42:24',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-27 09:42:24',	'2024-06-27 09:42:24',	NULL,	41),
(1,	'2024-06-27 12:19:40',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-27 12:19:40',	'2024-06-27 12:19:40',	NULL,	42),
(1,	'2024-06-27 14:31:48',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-27 14:31:48',	'2024-06-27 14:31:48',	NULL,	43),
(1,	'2024-06-27 14:35:50',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-27 14:35:50',	'2024-06-27 14:35:50',	NULL,	44),
(1,	'2024-06-27 15:42:08',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-06-27 15:42:08',	'2024-06-27 15:42:08',	NULL,	45),
(1,	'2024-07-02 19:30:05',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-07-02 19:30:05',	'2024-07-02 19:30:05',	NULL,	46),
(1,	'2024-07-02 19:30:13',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-07-02 19:30:13',	'2024-07-02 19:30:13',	NULL,	47),
(1,	'2024-07-02 20:45:57',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-07-02 20:45:57',	'2024-07-02 20:45:57',	NULL,	48),
(1,	'2024-07-03 08:40:33',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-07-03 08:40:33',	'2024-07-03 08:40:33',	NULL,	49),
(1,	'2024-07-03 09:39:04',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-07-03 09:39:04',	'2024-07-03 09:39:04',	NULL,	50),
(1,	'2024-07-03 09:43:50',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-07-03 09:43:50',	'2024-07-03 09:43:50',	NULL,	51),
(1,	'2024-07-03 10:16:03',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-07-03 10:16:03',	'2024-07-03 10:16:03',	NULL,	52),
(1,	'2024-07-03 10:17:23',	'12345',	'NULL',	'172.24.0.1',	'sautenkoda@edu.mos.ru',	'correct',	'0',	'2024-07-03 10:17:23',	'2024-07-03 10:17:23',	NULL,	53);

DROP TABLE IF EXISTS "spt_spr_access_status";
DROP SEQUENCE IF EXISTS spt_spr_access_status_spt_spr_access_status_id_seq;
CREATE SEQUENCE spt_spr_access_status_spt_spr_access_status_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."spt_spr_access_status" (
    "spt_spr_access_status_id" bigint DEFAULT nextval('spt_spr_access_status_spt_spr_access_status_id_seq') NOT NULL,
    "spt_spr_access_status_name" character varying(150) NOT NULL,
    "spt_spr_access_status_status" integer DEFAULT '1' NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_at" timestamp(0),
    CONSTRAINT "spt_spr_access_status_pkey" PRIMARY KEY ("spt_spr_access_status_id")
) WITH (oids = false);

INSERT INTO "spt_spr_access_status" ("spt_spr_access_status_id", "spt_spr_access_status_name", "spt_spr_access_status_status", "created_at", "updated_at", "deleted_at") VALUES
(1,	'В работе',	1,	NULL,	NULL,	NULL),
(2,	'Отклонено',	1,	NULL,	NULL,	NULL),
(3,	'Доступ предоставлен',	1,	NULL,	NULL,	NULL),
(4,	'Доступ аннулирован',	1,	NULL,	NULL,	NULL);

DROP TABLE IF EXISTS "spt_spr_access_type";
DROP SEQUENCE IF EXISTS spt_spr_access_type_spt_spr_access_type_id_seq;
CREATE SEQUENCE spt_spr_access_type_spt_spr_access_type_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."spt_spr_access_type" (
    "spt_spr_access_type_id" bigint DEFAULT nextval('spt_spr_access_type_spt_spr_access_type_id_seq') NOT NULL,
    "spt_spr_access_type_name" character varying(100) NOT NULL,
    "spt_spr_access_type_comment" character varying(100) DEFAULT 'NULL',
    "spt_spr_access_type_status" integer DEFAULT '1' NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_at" timestamp(0),
    CONSTRAINT "spt_spr_access_type_pkey" PRIMARY KEY ("spt_spr_access_type_id")
) WITH (oids = false);

INSERT INTO "spt_spr_access_type" ("spt_spr_access_type_id", "spt_spr_access_type_name", "spt_spr_access_type_comment", "spt_spr_access_type_status", "created_at", "updated_at", "deleted_at") VALUES
(1,	'Нет доступа',	'NULL',	1,	NULL,	NULL,	NULL),
(2,	'Чтение',	'NULL',	1,	NULL,	NULL,	NULL),
(3,	'Полный доступ',	'NULL',	1,	NULL,	NULL,	NULL),
(4,	'Кроме статистики',	'NULL',	1,	NULL,	NULL,	NULL);

DROP TABLE IF EXISTS "spt_spr_sex";
DROP SEQUENCE IF EXISTS spt_spr_sex_spt_spr_sex_id_seq;
CREATE SEQUENCE spt_spr_sex_spt_spr_sex_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."spt_spr_sex" (
    "spt_spr_sex_id" bigint DEFAULT nextval('spt_spr_sex_spt_spr_sex_id_seq') NOT NULL,
    "spt_spr_sex_name" character varying(150) NOT NULL,
    "spt_spr_sex_status" integer DEFAULT '1' NOT NULL,
    "spt_spr_sex_short" character varying(100) DEFAULT 'NULL',
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_at" timestamp(0),
    CONSTRAINT "spt_spr_sex_pkey" PRIMARY KEY ("spt_spr_sex_id")
) WITH (oids = false);

INSERT INTO "spt_spr_sex" ("spt_spr_sex_id", "spt_spr_sex_name", "spt_spr_sex_status", "spt_spr_sex_short", "created_at", "updated_at", "deleted_at") VALUES
(1,	'Мужской',	1,	'М',	NULL,	NULL,	NULL),
(2,	'Женский',	1,	'Ж',	NULL,	NULL,	NULL);

DROP TABLE IF EXISTS "spt_spr_status";
DROP SEQUENCE IF EXISTS spt_spr_status_spt_spr_status_id_seq;
CREATE SEQUENCE spt_spr_status_spt_spr_status_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."spt_spr_status" (
    "spt_spr_status_id" bigint DEFAULT nextval('spt_spr_status_spt_spr_status_id_seq') NOT NULL,
    "spt_spr_status_name" character varying(100) NOT NULL,
    "spt_spr_status_comment" character varying(100) DEFAULT 'NULL',
    "spt_spr_status_status" integer DEFAULT '1' NOT NULL,
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_at" timestamp(0),
    "spt_spr_status_short" character varying(255),
    CONSTRAINT "spt_spr_status_pkey" PRIMARY KEY ("spt_spr_status_id")
) WITH (oids = false);

INSERT INTO "spt_spr_status" ("spt_spr_status_id", "spt_spr_status_name", "spt_spr_status_comment", "spt_spr_status_status", "created_at", "updated_at", "deleted_at", "spt_spr_status_short") VALUES
(1,	'Действует',	'NULL',	1,	NULL,	NULL,	NULL,	NULL),
(2,	'Не действует',	'NULL',	1,	NULL,	NULL,	NULL,	NULL);

DROP TABLE IF EXISTS "spt_users";
DROP SEQUENCE IF EXISTS spt_users_spt_user_id_seq;
CREATE SEQUENCE spt_users_spt_user_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 START 38 CACHE 1;

CREATE TABLE "public"."spt_users" (
    "spt_user_login" character varying(100) NOT NULL,
    "spt_user_passwd" character varying(100) NOT NULL,
    "spt_user_salt" character varying(25) NOT NULL,
    "spt_user_reg_date" timestamp(0),
    "spt_user_last_login" timestamp(0),
    "spt_user_login_num" character varying(100) DEFAULT 'NULL',
    "spt_user_email" character varying(100) NOT NULL,
    "spt_user_email_confirm" smallint NOT NULL,
    "spt_user_dr" date,
    "spt_user_mobile" character varying(100) DEFAULT 'NULL',
    "spt_user_doljnost" character varying(100) DEFAULT 'NULL',
    "spt_user_name" character varying(100) DEFAULT 'NULL',
    "spt_user_ip_reg" character varying(20) DEFAULT 'NULL',
    "spt_user_hash" character varying(100) DEFAULT 'NULL',
    "spt_oo_id" integer,
    "spt_user_comment" character varying(1000) DEFAULT 'NULL',
    "spt_user_block" smallint DEFAULT '0' NOT NULL,
    "spt_users_type" integer DEFAULT '1',
    "spt_skype_name" character varying(100) DEFAULT 'NULL',
    "spt_users_rass" smallint,
    "spt_user_ts" smallint DEFAULT '1',
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_at" timestamp(0),
    "spt_user_id" bigint DEFAULT nextval('spt_users_spt_user_id_seq') NOT NULL,
    "remember_token" character varying(150),
    "email" character varying(255),
    "name" character varying(255),
    "password" character varying(255),
    "password_regen" character varying(255),
    "email_verified_at" timestamp,
    "spt_users_status" integer DEFAULT '1',
    CONSTRAINT "spt_users_pkey" PRIMARY KEY ("spt_user_id")
) WITH (oids = false);

INSERT INTO "spt_users" ("spt_user_login", "spt_user_passwd", "spt_user_salt", "spt_user_reg_date", "spt_user_last_login", "spt_user_login_num", "spt_user_email", "spt_user_email_confirm", "spt_user_dr", "spt_user_mobile", "spt_user_doljnost", "spt_user_name", "spt_user_ip_reg", "spt_user_hash", "spt_oo_id", "spt_user_comment", "spt_user_block", "spt_users_type", "spt_skype_name", "spt_users_rass", "spt_user_ts", "created_at", "updated_at", "deleted_at", "spt_user_id", "remember_token", "email", "name", "password", "password_regen", "email_verified_at", "spt_users_status") VALUES
('',	'353cccdab95d7419c44ec35b959f692e',	'853',	'2019-07-11 23:03:14',	'2023-08-06 19:41:42',	'877',	'sautenkoda@edu.mos.ru',	0,	NULL,	NULL,	'5',	'12345',	'93.80.245.17',	'095978645385c570486eed4e11a518e1',	30,	'qwas1',	0,	7,	'',	1,	1,	NULL,	'2023-11-29 09:12:39',	NULL,	1,	'vguQC1fGVemmr54oBaZmVMa9r3ebBq5Gjnzr7M0XmeZcvPtqS5G8ywCh3eMm',	'sautenkoda@edu.mos.ru',	'12345',	'$2y$10$CctbKVr/UD6e8hgp9UJjiej.45wQu14/5fiP/KsmqoTjWzdzD.dSO',	'1',	NULL,	NULL),
('sautenkoda@edu.mos.rudfgvcbvcb',	'$2y$10$dBv2xH7Q/P7AXrYGezDSK.d43fPJX/l6VxMSojIQFbYjnp0NOjFAO',	'927',	NULL,	NULL,	'NULL',	'sautenkoda@edu.mos.rudfgvcbvcb',	0,	NULL,	'NULL',	'NULL',	'NULL',	'NULL',	'NULL',	NULL,	'NULL',	0,	1,	'NULL',	NULL,	1,	'2024-06-07 17:02:43',	'2024-06-07 17:02:43',	NULL,	34,	NULL,	'sautenkoda@edu.mos.rudfgvcbvcb',	'вапавп',	'$2y$10$SzMxKeKiwV4inFK1NBs/i.L3lr6kGyABU/hTe5GHHBdWlMxR.UzAy',	NULL,	NULL,	1),
('sautenkoda@edu.mos.rudfgf',	'$2y$10$1QEuX3UvcHlToa.lLMPxrOeM/bqGgPvHEAVeTixFw/djsqVHVut8a',	'149',	NULL,	NULL,	'NULL',	'sautenkoda@edu.mos.rudfgf',	0,	NULL,	'NULL',	'NULL',	'NULL',	'NULL',	'NULL',	NULL,	'NULL',	0,	1,	'NULL',	NULL,	1,	'2024-06-07 17:04:04',	'2024-06-07 17:04:04',	NULL,	35,	NULL,	'sautenkoda@edu.mos.rudfgf',	'выаапвп',	'$2y$10$tszKVBMRfOiHT5TRWqK5ju/putUIzDl6gdrg9DdAx16c6mMYUHrny',	NULL,	NULL,	1),
('sautenkoda@edu.mos.rurfff',	'$2y$10$XAZ.espucKfg3Ykim0kIK.7ljy40NTKPjNnhbaWzqSuFJxjK4CIwy',	'271',	NULL,	NULL,	'NULL',	'sautenkoda@edu.mos.rurfff',	0,	NULL,	'NULL',	'NULL',	'NULL',	'NULL',	'NULL',	NULL,	'NULL',	0,	1,	'NULL',	NULL,	1,	'2024-06-07 17:54:43',	'2024-06-07 17:54:43',	NULL,	36,	NULL,	'sautenkoda@edu.mos.rurfff',	'ывавып',	'$2y$10$o4xbps5/l2o6K1bte8KkiejrCRUg3xiBvWB4ABUn0DCXAVaQKvu8C',	NULL,	NULL,	1),
('sautenkoda@edu.mos.rudfg',	'$2y$10$6u7NUz./p58VC2/Zij/dk.4aI5EzsPzc7/yWH9ZLGwfmLjCpMhOhi',	'415',	NULL,	NULL,	'NULL',	'sautenkoda@edu.mos.rudfg',	0,	NULL,	'NULL',	'NULL',	'NULL',	'NULL',	'NULL',	NULL,	'NULL',	0,	1,	'NULL',	NULL,	1,	'2024-06-10 12:31:37',	'2024-06-10 12:56:04',	NULL,	37,	NULL,	'sautenkoda@edu.mos.rudfg',	'вапавп',	'$2y$10$QulKiAVZQNPzB75kNMROfuk7tUbDRt.3C0P7Ksanz28OOYyCjojBW',	NULL,	'2024-06-10 12:56:04',	1),
('sautenkoda@edu.mos.rufdgdfgd',	'$2y$10$PHp/XSayhdBut3./l.UYRuTKb6U9DZ6JXW5kvTx.m4Q70yn10oKae',	'762',	NULL,	NULL,	'NULL',	'sautenkoda@edu.mos.rufdgdfgd',	0,	NULL,	'NULL',	'NULL',	'NULL',	'NULL',	'NULL',	NULL,	'NULL',	0,	1,	'NULL',	NULL,	1,	'2024-06-10 14:25:10',	'2024-06-10 14:25:39',	NULL,	38,	NULL,	'sautenkoda@edu.mos.rufdgdfgd',	'свыпваып',	'$2y$10$T7IODdp/rvHRMASbwHIULu3OSBRxVyIInLCo/AGDUsM/UCA98LX9K',	NULL,	'2024-06-10 14:25:39',	1);

DROP TABLE IF EXISTS "spt_users_type";
DROP SEQUENCE IF EXISTS spt_users_type_spt_users_type_id_seq;
CREATE SEQUENCE spt_users_type_spt_users_type_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 CACHE 1;

CREATE TABLE "public"."spt_users_type" (
    "spt_users_type_id" bigint DEFAULT nextval('spt_users_type_spt_users_type_id_seq') NOT NULL,
    "spt_users_type_name" character varying(100) NOT NULL,
    "spt_users_type_status" smallint DEFAULT '1' NOT NULL,
    "spt_users_type_comment" character varying(100),
    "spt_users_type_posts" character varying(100),
    "spt_users_type_admin" smallint DEFAULT '0',
    "spt_users_type_s1" smallint DEFAULT '0',
    "spt_users_type_s2" smallint DEFAULT '0',
    "spt_users_type_s3" smallint DEFAULT '0',
    "spt_users_type_s4" smallint DEFAULT '0',
    "spt_users_type_s5" smallint DEFAULT '0',
    "spt_users_type_s6" smallint DEFAULT '0',
    "spt_users_type_s7" smallint DEFAULT '0',
    "created_at" timestamp(0),
    "updated_at" timestamp(0),
    "deleted_at" timestamp(0),
    "spt_users_type_s8" smallint DEFAULT '0',
    "spt_users_type_s9" smallint DEFAULT '0',
    "spt_users_type_s10" smallint DEFAULT '0',
    "spt_users_type_s11" integer DEFAULT '0',
    CONSTRAINT "spt_users_type_pkey" PRIMARY KEY ("spt_users_type_id")
) WITH (oids = false);

INSERT INTO "spt_users_type" ("spt_users_type_id", "spt_users_type_name", "spt_users_type_status", "spt_users_type_comment", "spt_users_type_posts", "spt_users_type_admin", "spt_users_type_s1", "spt_users_type_s2", "spt_users_type_s3", "spt_users_type_s4", "spt_users_type_s5", "spt_users_type_s6", "spt_users_type_s7", "created_at", "updated_at", "deleted_at", "spt_users_type_s8", "spt_users_type_s9", "spt_users_type_s10", "spt_users_type_s11") VALUES
(6,	'Куратор округа',	1,	'',	NULL,	0,	3,	3,	3,	3,	1,	1,	0,	NULL,	NULL,	NULL,	0,	0,	0,	0),
(4,	'Специалист ГППЦ',	1,	'',	'8,3,7',	0,	3,	3,	3,	3,	1,	1,	0,	NULL,	NULL,	NULL,	0,	0,	0,	0),
(5,	'Администратор',	1,	'',	'',	0,	3,	3,	3,	3,	3,	3,	3,	NULL,	NULL,	NULL,	0,	0,	0,	0),
(1,	'Директор ОО',	1,	NULL,	NULL,	0,	3,	3,	3,	3,	1,	1,	0,	'2023-08-07 21:19:48',	'2023-08-07 21:32:45',	NULL,	0,	0,	0,	0),
(8,	'gfh',	2,	'fghfgh',	NULL,	3,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'2023-08-21 08:33:31',	'2023-08-25 14:49:19',	NULL,	0,	0,	0,	0),
(7,	'Суперадминистратор',	1,	NULL,	NULL,	3,	3,	3,	3,	3,	3,	3,	3,	NULL,	'2023-12-27 01:19:58',	NULL,	3,	3,	3,	3);

-- 2024-07-05 08:02:46.80437+03
