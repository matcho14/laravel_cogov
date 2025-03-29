-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 29, 2025 at 03:10 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `my_design_gorgov`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dashboards`
--

CREATE TABLE `dashboards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ask_ar` varchar(255) NOT NULL,
  `ask_en` varchar(255) NOT NULL,
  `answer_ar` text NOT NULL,
  `answer_en` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `ask_ar`, `ask_en`, `answer_ar`, `answer_en`, `created_at`, `updated_at`) VALUES
(1, 'ما هو الهدف من هذا التطبيق الويب؟', 'what is the purpose of this web app', 'هدف تطبيقنا الويب هو توفير منصة شاملة وأمنة وفعّالة لإدارة الاجتماعات والقرارات المطروحة. يُسهّل التطبيق العملية الكاملة من التخطيط وإجراء الاجتماعات إلى توثيق النتائج والمتابعة مع البنود المطلوب تنفيذها.', 'The purpose of our web app is to provide a comprehensive, secure, and efficient platform for managing meetings and circulated resolutions. It streamlines the entire process from planning and conducting meetings to documenting outcomes and following up on action items.', '2025-03-25 19:11:43', '2025-03-25 19:11:43');

-- --------------------------------------------------------

--
-- Table structure for table `introductionbodies`
--

CREATE TABLE `introductionbodies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `p_head_ar` varchar(255) NOT NULL,
  `p_head_en` varchar(255) NOT NULL,
  `p_body_ar` text NOT NULL,
  `p_body_en` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `introductionbodies`
--

INSERT INTO `introductionbodies` (`id`, `p_head_ar`, `p_head_en`, `p_body_ar`, `p_body_en`, `created_at`, `updated_at`) VALUES
(1, 'واجهة سهلة الاستخدام 1', 'User-Friendly Interface', '\"يضمن تصميمنا البديهي أن يتمكن جميع المشاركين، سواء كانوا من محترفي التكنولوجيا أو غير الملمين بها، من التنقل بسهولة عبر المنصة. تعرض لوحة التحكم المنظمة بشكل واضح الاجتماعات القادمة، والمهام العالقة، والإشعارات المهمة.\"', 'Our intuitive design ensures that all participants, whether tech-savvy or not, can easily navigate the platform. An organized dashboard highlights upcoming meetings, pending tasks, and important notifications.', '2025-03-28 12:56:13', '2025-03-28 14:38:33'),
(2, '\"إدارة شاملة لجدول الأعمال\" أو \"إدارة مُتكاملة للأنشطة المخططة\"', 'Comprehensive Agenda Management', '\"أنشئ جَدْوَلَ أَعْمَالٍ مُفَصَّلًا بِسُهُولَة. يُـمَكِّنُكَ DIGIHUB مِنْ تَحْدِيدِ جَدْوَلِ الأَعْمَالِ قَبْلَ الاجْتِمَاعَاتِ بِوَقْتٍ كَافٍ، وَتَحْدِيثِهِ أَوْ تَعْدِيلِهِ بِسُهُولَةٍ عِنْدَ الحَاجَة. يُمْكِنُ لِلْمُشَارِكِينَ مُعَايَنَةُ جَدْوَلِ الأَعْمَالِ قَبْلَ الْوَقْتِ، مِمَّا يُـضْمِنُ حُضُورَهُمْ مُسْتَعِدِّينَ وَعَلَى دِرَايَةٍ كَامِلَة.\"', 'Create detailed agendas with ease. DIGIHUB allows you to set agendas well in advance of meetings, and easily update or modify them as needed. Participants can view the agenda beforehand, ensuring they come prepared and informed.', '2025-03-28 13:07:29', '2025-03-28 13:07:29'),
(3, '\"دمج التقويم\"', 'Calendar Integration', '\"قم بمزامنة MyMeetings مع تقويمك الحالي لإضافة أوقات الاجتماعات تلقائيًا واستلام التذكيرات. وهذا يضمن لك عدم تفويت أي اجتماع مهم.\"', 'Sync MyMeetings with your existing calendar to automatically populate meeting times and receive reminders. This ensures that you never miss an important gathering.', '2025-03-28 21:38:11', '2025-03-28 21:38:11'),
(4, '\"إمكانية الوصول\"', 'Accessibility', '\"MyMeetings متاحة على جميع الأجهزة (سطح المكتب، اللوحي، المحمول)، مما يتيح لك إدارة الاجتماعات في أي وقت ومن أي مكان. سواء كنت في المكتب أو في تنقل، تبقيك منصتنا على اتصال ومنظمًا.\"', 'MyMeetings is available on all devices (desktop, tablet, mobile), allowing you to manage meetings anytime, anywhere. Whether you’re in the office or on the go, our platform keeps you connected and organized.', '2025-03-28 21:39:58', '2025-03-28 21:39:58');

-- --------------------------------------------------------

--
-- Table structure for table `introductionheads`
--

CREATE TABLE `introductionheads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `description_ar` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `introductionheads`
--

INSERT INTO `introductionheads` (`id`, `title_ar`, `title_en`, `description_ar`, `description_en`, `image`, `created_at`, `updated_at`) VALUES
(3, 'مقدمه', 'introduction', '\"مرحبًا بكم في MyMeetings. نحن ملتزمون بتقديم حلول استثنائية في الحوكمة والالتزام والأمان لتعزيز الممارسات التنظيمية في مؤسستكم. اكتشف خدماتنا لمعرفة المزيد عن كيفية دعمنا لاحتياجاتكم.\"', 'Welcome to MyMeetings. We are committed to providing exceptional governance, compliance, and security solutions to enhance your organizational practices. Explore our offerings to learn more about how we can support your needs.', '1743180121_introduction.jpg', '2025-03-28 14:42:01', '2025-03-28 14:42:01');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leadership_news`
--

CREATE TABLE `leadership_news` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `content_ar` text NOT NULL,
  `content_en` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leadership_news`
--

INSERT INTO `leadership_news` (`id`, `title_ar`, `title_en`, `content_ar`, `content_en`, `image`, `created_at`, `updated_at`) VALUES
(12, 'عنوان الفقرة الاولى', 'Title Goes Here', 'محتوى الفقرة الاولى', 'Nulla est incididunt rerum ea ea sint sed omnis. Sed ut fugiat ut eos...', '1742856944.jpg', '2025-03-24 20:55:44', '2025-03-24 20:55:44'),
(13, 'عنوان الفقرة الثاية', 'Title Goes Here 2', 'محتوى الفقرة 2', 'Nulla est incididunt rerum ea ea sint sed omnis. Sed ut fugiat ut eos...   2', '1742856990.jpg', '2025-03-24 20:56:30', '2025-03-24 20:56:30'),
(14, 'عنوان الفقرة الثالثة', 'Title Goes Here 3', 'محتوى الفقرة 3', 'Nulla est incididunt rerum ea ea sint sed omnis. Sed ut fugiat ut eos...', '1742857030.jpg', '2025-03-24 20:57:10', '2025-03-24 20:57:10');

-- --------------------------------------------------------

--
-- Table structure for table `locations_heads`
--

CREATE TABLE `locations_heads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `description_ar` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `locations_heads`
--

INSERT INTO `locations_heads` (`id`, `title_ar`, `title_en`, `description_ar`, `description_en`, `image`, `created_at`, `updated_at`) VALUES
(5, 'مواقعنا 1', 'our locations', 'عنواوين مواقعنا', 'our office locations', '1743163082_locations.jpg', '2025-03-28 09:58:02', '2025-03-28 18:08:50');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_03_23_202123_create_dashboards_table', 2),
(5, '2025_03_23_213646_create_sliders_table', 2),
(6, '2025_03_23_235412_create_quick_links_table', 3),
(7, '2025_03_24_210017_create_leadership_news_table', 4),
(8, '2025_03_24_222526_make_image_nullable_in_leadership_news_table', 5),
(9, '2025_03_24_232205_create_our_services_table', 6),
(10, '2025_03_25_203543_create_faqs_table', 7),
(11, '2025_03_25_213222_create_our_managements_table', 8),
(12, '2025_03_25_223518_create_trainings_table', 9),
(13, '2025_03_25_234535_create_ourlocation_heads_table', 10),
(14, '2025_03_27_230239_create_ourlocation_head_table', 11),
(16, '2025_03_27_231624_create_our_location_bodies_table', 12),
(17, '2025_03_28_002944_create_locations_heads_table', 13),
(18, '2025_03_28_120120_create_offices_location_bodies_table', 14),
(19, '2025_03_28_134441_create_introductionheads_table', 15),
(20, '2025_03_28_143241_create_introductionbodies_table', 16),
(21, '2025_03_28_152013_create_supports_table', 17),
(22, '2025_03_28_171325_create_sourcepageheads_table', 18),
(23, '2025_03_28_180415_create_sourcepagebodies_table', 19),
(24, '2025_03_28_200949_create_servicespageheads_table', 20),
(25, '2025_03_28_205144_create_servicespagebodies_table', 21);

-- --------------------------------------------------------

--
-- Table structure for table `offices_location_bodies`
--

CREATE TABLE `offices_location_bodies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `office_name_ar` varchar(255) NOT NULL,
  `office_name_en` varchar(255) NOT NULL,
  `address_ar` varchar(255) NOT NULL,
  `address_en` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offices_location_bodies`
--

INSERT INTO `offices_location_bodies` (`id`, `office_name_ar`, `office_name_en`, `address_ar`, `address_en`, `phone`, `email`, `created_at`, `updated_at`) VALUES
(3, 'مكتب 1', 'office 1', 'القاهرة - الجيزة - الهرم', 'cairo-giza-haram', '01554013330', 'matcho1419@gmail.com', '2025-03-28 10:58:15', '2025-03-28 10:58:15'),
(4, 'مكتب 2', 'office 2', 'السعودية - جدة', 'saudi arabia - geda', '00966166000', 'ammarelsawy33@gmail.com', '2025-03-28 10:58:57', '2025-03-28 10:58:57');

-- --------------------------------------------------------

--
-- Table structure for table `ourlocation_head`
--

CREATE TABLE `ourlocation_head` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `description_ar` text NOT NULL,
  `description_en` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ourlocation_heads`
--

CREATE TABLE `ourlocation_heads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `description_ar` varchar(255) NOT NULL,
  `description_en` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `our_location_bodies`
--

CREATE TABLE `our_location_bodies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_name_ar` varchar(255) NOT NULL,
  `site_name_en` varchar(255) NOT NULL,
  `address_ar` text NOT NULL,
  `address_en` int(11) NOT NULL,
  `phone_ar` varchar(255) NOT NULL,
  `phone_en` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `our_managements`
--

CREATE TABLE `our_managements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name_ar` varchar(255) NOT NULL,
  `name_en` varchar(255) NOT NULL,
  `job_title_ar` varchar(255) NOT NULL,
  `job_title_en` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `our_managements`
--

INSERT INTO `our_managements` (`id`, `name_ar`, `name_en`, `job_title_ar`, `job_title_en`, `image`, `created_at`, `updated_at`) VALUES
(2, 'احمد شمس 1', 'ahmed shams', 'مطور واجهات اماميه', 'front end developer', '1742940845.jpg', '2025-03-25 20:06:29', '2025-03-25 20:16:13'),
(4, 'احمد رمضان', 'ahmed ramadan', 'مطور واجهات اماميه', 'laravel developer', '1742941433.jpg', '2025-03-25 20:23:53', '2025-03-25 20:23:53');

-- --------------------------------------------------------

--
-- Table structure for table `our_resources`
--

CREATE TABLE `our_resources` (
  `id` int(100) NOT NULL,
  `ask_ar` text NOT NULL,
  `ask_en` text NOT NULL,
  `answer_ar` text NOT NULL,
  `answer_en` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `our_resources`
--

INSERT INTO `our_resources` (`id`, `ask_ar`, `ask_en`, `answer_ar`, `answer_en`) VALUES
(2, 'معايير الصناعة وأفضل الممارسات', 'industry standards and best practices', 'نعتمد على معايير الصناعة المعتمدة وأفضل الممارسات لضمان أن منصتنا تلبي أعلى مستويات الاحترافية والكفاءة، بما في ذلك:\r\n\r\nISO 9001 : نهجنا في إدارة الجودة يتوافق مع معايير ISO 9001، مما يضمن مستوى متسق من الخدمة يعزز رضا العملاء.\r\nISO/IEC 27001 : نلتزم بهذه المعيار الدولي لإدارة أمن المعلومات، الذي يُوجِد استراتيجيات حماية البيانات وممارسات الأمان لدينا.\r\nCOBIT : يساعد هذا الإطارنا على تطابق أهداف التكنولوجيا مع أهداف الأعمال، مما يضمن حوكمة فعالة وإدارة تكنولوجيا المعلومات.', 'We draw upon established industry standards and best practices to ensure our platform meets the highest levels of professionalism and efficacy, including:\r\nISO 9001: Our quality management approach aligns with ISO 9001 standards, ensuring a consistent level of service that enhances customer satisfaction.\r\nISO/IEC 27001: We adhere to this international standard for information security management, which guides our data protection strategies and security practices.\r\nCOBIT: This framework helps us align IT goals with business objectives, ensuring effective governance and IT management practices.');

-- --------------------------------------------------------

--
-- Table structure for table `our_services`
--

CREATE TABLE `our_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ask_en` varchar(255) NOT NULL,
  `ask_ar` text NOT NULL,
  `answer_en` text NOT NULL,
  `answer_ar` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `our_services`
--

INSERT INTO `our_services` (`id`, `ask_en`, `ask_ar`, `answer_en`, `answer_ar`, `created_at`, `updated_at`) VALUES
(3, 'Governance Framework support', 'إطار حوكمة الدعم', 'Effective governance provides the foundation for any successful organization. Our services support robust governance through:\r\nPolicy Management Streamline the creation, dissemination, and review of governance policies. Our platform ensures that all relevant documents are easily accessible to stakeholders, promoting transparency and compliance. Board and Committee Roles Clearly define roles and responsibilities within your governance structure. Our tools help facilitate effective communication of these roles, ensuring that all participants understand their contributions to meetings and decision-making. Attendance and Participation Tracking Maintain accurate records of attendance and participation, essential for accountability and governance compliance. Our automated tracking feature simplifies this critical aspect of governance.', 'الحوكمة الفعالة تشكل أساسًا لأي مؤسسة ناجحة. خدماتنا تدعم الحوكمة القوية عبر:\r\n\r\nإدارة السياسات : تبسيط إنشاء السياسات الحوكمة، ونشرها، ومراجعتها. تتيح منصتنا الوصول السهل إلى جميع المستندات ذات الصلة لجميع أصحاب المصلحة، مما يعزز الشفافية والامتثال.\r\nتحديد أدوار مجالس اللجان : توضيح الأدوار والمسؤوليات داخل هيكلية الحوكمة لديك. تساعد أدواتنا على توضيح هذه الأدوار بشكل فعّال، مما يضمن فهم جميع المشاركين لمساهماتهم في الاجتماعات واتخاذ القرارات.\r\nتتبع الحضور والمشاركة : الحفاظ على سجلات دقيقة للحضور والمشاركة، وهي أمر حيوي لضمان المساءلة والامتثال للحوكمة. تُبسط ميزة التتبع التلقائي هذه الجوانب الحرجة في عملية الحوكمة.', '2025-03-25 01:05:23', '2025-03-25 01:05:23'),
(4, 'Enhanced Security Protocols', 'بروتوكولات أمان مُعززة', 'We prioritize the protection of your organization’s sensitive information. Our security measures include: End-to-End Encryption : Safeguard your data with robust encryption both in transit and at rest, ensuring that only authorized users can access meeting content and sensitive documents. Regular Security Audits: Benefit from regular security assessments and audits to identify vulnerabilities and ensure that our platform meets the highest security standards.', 'نضع حماية المعلومات الحساسة لمؤسستك في المقدمة. تشمل إجراءاتنا الأمنية:\r\n\r\nالتشفير من конце إلى آخر : حماية بياناتك بواسطة تشفير قوي أثناء النقل والتخزين، مما يضمن أن الوصول إليها يكون فقط لمستخدمي المُصرَّحين.\r\nفحوصات أمنية دورية : استفيد من الفحوصات والتقييمات الأمنية الدورية لتحديد الثغرات وضمان أن منصتنا تتوافق مع أعلى معايير الأمان.', '2025-03-25 01:18:02', '2025-03-25 01:18:02');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quick_links`
--

CREATE TABLE `quick_links` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quick_links`
--

INSERT INTO `quick_links` (`id`, `title_ar`, `title_en`, `url`, `created_at`, `updated_at`) VALUES
(26, 'لينك معدل', 'link updated', 'https://google.com', '2025-03-24 18:14:05', '2025-03-26 18:05:17'),
(27, 'لينك 2', 'link2', 'https://www.youtube.com', '2025-03-24 18:16:09', '2025-03-24 18:16:09');

-- --------------------------------------------------------

--
-- Table structure for table `servicespagebodies`
--

CREATE TABLE `servicespagebodies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `p_head_ar` varchar(10000) NOT NULL,
  `p_head_en` varchar(1000) NOT NULL,
  `p_body_ar` text NOT NULL,
  `p_body_en` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `servicespagebodies`
--

INSERT INTO `servicespagebodies` (`id`, `p_head_ar`, `p_head_en`, `p_body_ar`, `p_body_en`, `created_at`, `updated_at`) VALUES
(3, '\"مساندة الهيكل التنظيمي للحوكمة\"', 'Governance Framework Support', '\"تُشكِّل الحوكمة الفعالة الأساس لأي مؤسسة ناجحة. تدعم خدماتنا الحوكمة القوية من خلال:\r\n\r\nإدارة السياسات: بَسِّط عمليات إنشاء سياسات الحوكمة ونشرها ومراجعتها. تضمن منصتنا وصول جميع الوثائق ذات الصلة بسهولة لأصحاب المصلحة، مما يعزز الشفافية والالتزام.\r\n\r\nتحديد أدوار مجلس الإدارة واللجان: ضَع تعريفًا واضحًا للأدوار والمسؤوليات ضمن هيكل الحوكمة الخاص بك. تساعد أدواتنا في تسهيل الاتصال الفعال بهذه الأدوار، لضمان فهم جميع المشاركين لدورهم في الاجتماعات واتخاذ القرارات.\r\n\r\nتتبع الحضور والمشاركة: حافِظ على سجلات دقيقة للحضور والمشاركة، وهي عناصر أساسية للمساءلة والالتزام بمعايير الحوكمة. تُبَسِّط ميزة التتبع التلقائي لدينا هذا الجانب الحاسم من الحوكمة.\"', 'Effective governance provides the foundation for any successful organization. Our services support robust governance through:\r\n\r\nPolicy Management Streamline the creation, dissemination, and review of governance policies. Our platform ensures that all relevant documents are easily accessible to stakeholders, promoting transparency and compliance.\r\nBoard and Committee Roles Clearly define roles and responsibilities within your governance structure. Our tools help facilitate effective communication of these roles, ensuring that all participants understand their contributions to meetings and decision-making.\r\nAttendance and Participation Tracking Maintain accurate records of attendance and participation, essential for accountability and governance compliance. Our automated tracking feature simplifies this critical aspect of governance.', '2025-03-28 19:20:59', '2025-03-28 19:20:59'),
(5, '\"خدمات الامتثال التنظيمي\"', 'Regulatory Compliance Solutions', '\"يُعد التعامل مع البيئة المعقدة للوائح والامتثال أمرًا ضروريًا لأي مؤسسة. تقدم MyMeetings:\r\n\r\nData Retention Policies (سياسات الاحتفاظ بالبيانات):\r\nتحديد وإنفاذ سياسات الاحتفاظ بالبيانات بسهولة مع الالتزام بالمتطلبات التنظيمية، مما يضمن إدارة المعلومات الحساسة بأخلاقيات ووفقًا للإطار القانوني.\r\n\r\nAudit Trails (سجلات التدقيق):\r\nالحفاظ على سجلات تفصيلية لجميع الأنشطة المرتبطة بالاجتماعات، والقرارات المُتخذة، والتعديلات الحاصلة. تعزز سجلات التدقيق الشاملة الشفافية، وتُسهّل إجراء عمليات تدقيق الامتثال عند الضرورة.\"', 'Navigating the complex landscape of regulations and compliance is essential for any organization. MyMeetings offers:\r\n\r\nData Retention Policies Easily define and enforce data retention policies that comply with regulatory requirements, ensuring that sensitive information is managed ethically and legally.\r\nAudit Trails Keep detailed records of all meeting-related activities, decisions, and changes. Comprehensive audit trails enhance accountability and facilitate compliance audits whenever necessary.', '2025-03-28 21:28:45', '2025-03-28 21:28:45'),
(6, '\"إجراءات حماية مُطَوَّرة\"', 'Enhanced Security Protocols', '\"نُعطي أولوية قصوى لحماية المعلومات الحساسة في مؤسستكم. تشمل إجراءاتنا الأمنية:\r\n\r\nالتشفير من الطرف إلى الطرف (End-to-End Encryption):\r\nاحموا بياناتكم باستخدام تشفير قوي أثناء النقل والتخزين، مما يضمن وصول المحتوى والوثائق الحساسة فقط للمستخدمين المصرح لهم.\r\n\r\nالتدقيق الأمني الدوري (Regular Security Audits):\r\nاستفيدوا من عمليات التقييم والتدقيق الأمني الدورية لاكتشاف الثغرات وضمان توافق منصتنا مع أعلى المعايير الأمنية العالمية.\"', 'We prioritize the protection of your organization’s sensitive information. Our security measures include:\r\n\r\nEnd-to-End Encryption Safeguard your data with robust encryption both in transit and at rest, ensuring that only authorized users can access meeting content and sensitive documents.\r\nRegular Security Audits Benefit from regular security assessments and audits to identify vulnerabilities and ensure that our platform meets the highest security standards.', '2025-03-28 21:30:53', '2025-03-28 21:30:53');

-- --------------------------------------------------------

--
-- Table structure for table `servicespageheads`
--

CREATE TABLE `servicespageheads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `description_ar` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `servicespageheads`
--

INSERT INTO `servicespageheads` (`id`, `title_ar`, `title_en`, `description_ar`, `description_en`, `image`, `created_at`, `updated_at`) VALUES
(1, 'خدماتنا', 'Our Services', '\"في MyMeetings، ندرك الأهمية البالغة للحوكمة والالتزام والمعايير الأمنية في المشهد المؤسسي الحديث. صُممت خدماتنا المتخصصة لضمان أن اجتماعات مجلس الإدارة واللجان لا تُمكّن فحسب من اتخاذ قرارات فعالة، بل تلتزم أيضًا بأعلى معايير المساءلة وحماية البيانات. اكتشف كيف تعمل حلولنا المُصممة خصيصًا على تعزيز ممارسات الحوكمة وتأمين المعلومات الحساسة.\"', 'At MyMeetings, we recognize the critical importance of governance, compliance, and security in today\'s corporate landscape. Our dedicated services are designed to ensure that your board and committee meetings not only facilitate effective decision-making but also adhere to the highest standards of accountability and data protection. Explore how our tailored solutions enhance governance practices and secure sensitive information.', '1743193840_services.jpg', '2025-03-28 18:30:40', '2025-03-28 18:33:50');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('a05KG5BnXoTTCsQ8oe6lXK14xeRfIKrO1244R445', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibllOS21yVE5NQjZvbk8yb3dvYTE5OTRLWFNYeFdmaUJHTkg0UVJtTiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo2OiJsb2NhbGUiO3M6MjoiYXIiO3M6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjU3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXIvZGFzaGJvYXJkL2ludHJvZHVjdGlvbmJvZHkvaW5kZXgiO319', 1743205199),
('bRHMHnoLVEJvtCE6vjb55eVuZEW3IM3ZlIzKHu1G', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQ1JtbFV3SGlnUXduZjVIUEl4SVFXc3EwVU1xNHdnQlZqNFVJblZYNCI7czo2OiJsb2NhbGUiO3M6MjoiZW4iO3M6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZW4vaW50cm9kdWN0aW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1743205237),
('gx5dNS3my0jJQ4I3zXXOggPB2m9DuGcgKJ2eiDt6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUFRHODJ6dDlZN1FZVHRzem9WcGl1eFJVcWJPSzJoUHRwQjJzb2NlNiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hci9kYXNoYm9hcmQvc2VydmljZXNwYWdlYm9keS9pbmRleCI7fXM6NjoibG9jYWxlIjtzOjI6ImFyIjt9', 1743196860);

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `description_ar` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title_ar`, `title_en`, `description_ar`, `description_en`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(7, 'مهمتنا 1', 'Our Mission', 'تتمثل مهمتنا في تمكين المؤسسات من خلال التكنولوجيا المتقدمة التي تُبسّط عمليات الحوكمة وتعزز ثقافة التعاون والمساءلة. نهدف إلى إنشاء حلول لا تلبي فقط المتطلبات التنظيمية، بل تعمل أيضًا على تعزيز قدرات اتخاذ القرار، مما يضمن للقادة التركيز على ما يهم حقًا - دفع مؤسساتهم نحو الأمام.', 'Our mission is to empower organizations with cutting-edge technology that streamlines governance processes and fosters a culture of collaboration and accountability. We aim to create solutions that not only meet regulatory requirements but also enhance decision-making capabilities, ensuring that leaders can focus on what truly matters—driving their organizations forward.', '1742772313.avif', 0, '2025-03-23 21:25:13', '2025-03-26 18:04:20'),
(8, 'تقديم خدمة الاجتماعات', 'Introducing MyMeetings', 'بالنظر إلى الحاجة إلى منصة شاملة لإدارة اجتماعات مجالس الإدارة واللجان، قمنا بتطوير خدمة MyMeetings، المنتج الرئيسي لشركة MyCorgov. تم تصميم MyMeetings لتسهيل عقد اجتماعات منظمة وآمنة ومنتجة، حيث توفر مجموعة غنية من الميزات التي تلبي احتياجات محترفي الحوكمة الفريدة. بدءًا من إدارة جدول الأعمال وصولاً إلى أنظمة التصويت وتتبع القرارات، تم بناء MyMeetings لضمان تغطية كل جانب من جوانب تجربة الاجتماعات.', 'Recognizing the need for a comprehensive platform to manage board and committee meetings, we developed MyMeetings the flagship product of MyCorgov. MyMeetings is designed to facilitate organized, secure, and productive meetings, providing a rich array of features that cater to the unique needs of governance professionals. From agenda management to voting systems and resolution tracking, MyMeetings is built to ensure that every aspect of the meeting experience is covered.', '1742772961.avif', 0, '2025-03-23 21:36:01', '2025-03-23 21:36:01'),
(9, 'قيمتنا', 'Our Values', 'في MyCorgov ، نؤمن بـ:\r\n\r\nالابتكار : تطوير منتجاتنا باستمرار لتقديم الحلول الأكثر فعالية لمستخدمينا.\r\nالنزاهة : الالتزام بأعلى معايير الشفافية والأمان في جميع عملياتنا.\r\nالتركيز على العملاء : الاستماع بنشاط إلى عملائنا وتعديل خدماتنا لتلبية احتياجاتهم.\r\nالتعاون : تعزيز بيئة تزدهر فيها الأفكار ويؤدي العمل الجماعي إلى النجاح.', 'At MyCorgov, we believe in: Innovation: Constantly evolving our products to provide the most effective solutions for our users. Integrity: Upholding the highest standards of transparency and security in all our operations. Customer-Centricity: Actively listening to our clients and adapting our services to meet their needs. Collaboration: Fostering an environment where ideas can flourish and teamwork leads to success.', '1742773061.avif', 0, '2025-03-23 21:37:41', '2025-03-23 21:37:41'),
(10, 'انضم الينا فى رحلتنا', 'Join Us on Our Journey', 'مع استمرارنا في النمو والابتكار، ندعوك للانضمام إلينا في رحلتنا نحو تحسين حوكمة الشركات وإدارة الاجتماعات. إن التزامنا بالتميز ثابت لا يتزعزع، ونحن متحمسون لمساعدة مؤسسات مثل مؤسستك على تحقيق كفاءة وفعالية أكبر في عمليات الحوكمة الخاصة بكم.', 'As we continue to grow and innovate, we invite you to join us on our journey toward enhancing corporate governance and meeting management. Our commitment to excellence is unwavering, and we are excited to help organizations like yours achieve greater efficiency and effectiveness in your governance processes.', '1742773134.avif', 0, '2025-03-23 21:38:54', '2025-03-23 21:38:54');

-- --------------------------------------------------------

--
-- Table structure for table `sourcepagebodies`
--

CREATE TABLE `sourcepagebodies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `p_head_ar` varchar(255) NOT NULL,
  `p_head_en` varchar(255) NOT NULL,
  `p_body_ar` text NOT NULL,
  `p_body_en` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sourcepagebodies`
--

INSERT INTO `sourcepagebodies` (`id`, `p_head_ar`, `p_head_en`, `p_body_ar`, `p_body_en`, `created_at`, `updated_at`) VALUES
(3, '\"المعايير الصناعية وأفضل الممارسات\"', 'Industry Standards and Best Practices', '\"نعتمد على المعايير الصناعية الراسخة وأفضل الممارسات لضمان أن منصتنا تلتزم بأعلى مستويات الاحترافية والفعالية، بما في ذلك:\r\n\r\nالأيزو 9001: يتماشى منهجنا في إدارة الجودة مع معايير الآيزو 9001، لضمان مستوى ثابت من الخدمة يعزز رضا العملاء.\r\n\r\nالأيزو/آي إي سي 27001: نلتزم بهذا المعيار الدولي لإدارة أمن المعلومات، الذي يوجه استراتيجيات حماية البيانات وممارساتنا الأمنية.\r\n\r\nكوبيت (COBIT): يساعدنا هذا الإطار على محاذاة أهداف تكنولوجيا المعلومات مع الأهداف التجارية، لضمان فعالية ممارسات الحوكمة وإدارة تكنولوجيا المعلومات.\"', 'We draw upon established industry standards and best practices to ensure our platform meets the highest levels of professionalism and efficacy, including:\r\n\r\nISO 9001: Our quality management approach aligns with ISO 9001 standards, ensuring a consistent level of service that enhances customer satisfaction.\r\nISO/IEC 27001: We adhere to this international standard for information security management, which guides our data protection strategies and security practices.\r\nCOBIT: This framework helps us align IT goals with business objectives, ensuring effective governance and IT management practices.', '2025-03-28 16:24:45', '2025-03-28 16:24:45'),
(4, '\"الهياكل التشريعية والتنظيمية\"', 'Regulatory Frameworks', '\"نحرص على متابعة أبرز اللوائح التي تؤثر على عملائنا ومنصتنا من خلال الاستناد إلى والالتزام بـ:\r\n\r\nGDPR (اللائحة العامة لحماية البيانات):\r\nصُممت خدماتنا لتتوافق مع متطلبات GDPR الخاصة بحماية البيانات وخصوصية الأفراد في الاتحاد الأوروبي.\r\n\r\nSarbanes-Oxley Act - SOX (قانون ساربانيز-أوكسلي):\r\nندمج مبادئ من SOX لتعزيز الدقة في التقارير المالية والحفاظ على إجراءات امتثال صارمة للجهات المدرجة في البورصات الأمريكية.\r\n\r\nHIPAA (قانون قابلية التأمين الصحي والمحاسبة):\r\nبالنسبة للعملاء في القطاع الصحي، نضمن الامتثال لـ HIPAA لحماية معلومات المرضى الحساسة.\"', 'We stay informed about key regulations that impact our customers and our platform by referencing and adhering to:\r\n\r\nGDPR: Our services are designed to comply with GDPR requirements for data protection and privacy for individuals in the European Union.\r\nSarbanes-Oxley Act: We incorporate principles from SOX to enhance accuracy in financial reporting and to maintain stringent compliance measures for organizations listed in the US.\r\nHIPAA: For clients in the healthcare sector, we ensure compliance with HIPAA to protect sensitive patient information.', '2025-03-28 21:33:22', '2025-03-28 21:33:22'),
(5, '\"الأبحاث والقيادة الفكرية\"', 'Research and Thought Leadership', '\"نسعى باستمرار لتحسين منصتنا والبقاء في صدارة التوجهات الصناعية من خلال الاستفادة من الرؤى المستمدة من:\r\n\r\nتقارير شركة ماكينزي (McKinsey & Company):\r\nنستقي النتائج من شركات الاستشارات المرموقة لفهم أفضل الممارسات في حوكمة مجالس الإدارة والالتزام التنظيمي.\r\n\r\nمجلة هارفارد بزنس ريفيو (Harvard Business Review):\r\nنستفيد من المقالات ودراسات الحالة التي تقدم رؤى حول ممارسات مجالس الإدارة الفعالة وصنع القرارات الاستراتيجية.\r\n\r\nأطر حوكمة ديلويت (Deloitte Governance Frameworks):\r\nنطبق الإرشادات المتعلقة بنماذج الحوكمة الفعالة واستراتيجيات الامتثال التنظيمي.\"', 'To continuously improve our platform and stay ahead of industry trends, we leverage insights from:\r\n\r\nMcKinsey & Company Reports: Findings from reputable consulting firms to understand best practices in board governance and organizational compliance.\r\nHarvard Business Review: Articles and case studies providing insights into effective board practices and strategic decision-making.\r\nDeloitte Governance Frameworks: Guidelines on effective governance models and compliance strategies.', '2025-03-28 21:35:33', '2025-03-28 21:35:33');

-- --------------------------------------------------------

--
-- Table structure for table `sourcepageheads`
--

CREATE TABLE `sourcepageheads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `description_ar` varchar(255) NOT NULL,
  `description_en` varchar(255) NOT NULL,
  `image` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sourcepageheads`
--

INSERT INTO `sourcepageheads` (`id`, `title_ar`, `title_en`, `description_ar`, `description_en`, `image`, `created_at`, `updated_at`) VALUES
(2, 'مصادرنا', 'Our Sources', '\"في MyMeetings، نؤمن بقوة الأسس التي نرتكز عليها. إن التزامنا بالتميز في مجالات الحوكمة والالتزام والأمان يُدعَم بمجموعة متنوعة من المصادر الموثوقة التي تُرشد ممارساتنا وتُعزِّز خدماتنا.\"', 'At MyMeetings, we believe in the strength of our foundations. Our commitment to excellence in governance, compliance, and security is underpinned by a variety of reputable sources that inform our practices and enhance our offerings.', '1743183731_resources.jpg', '2025-03-28 15:42:11', '2025-03-28 15:42:36');

-- --------------------------------------------------------

--
-- Table structure for table `supports`
--

CREATE TABLE `supports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(1000) NOT NULL,
  `title_en` varchar(1000) NOT NULL,
  `description_ar` varchar(1000) NOT NULL,
  `description_en` text NOT NULL,
  `email_info_ar` varchar(255) NOT NULL,
  `email_info_en` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supports`
--

INSERT INTO `supports` (`id`, `title_ar`, `title_en`, `description_ar`, `description_en`, `email_info_ar`, `email_info_en`, `image`, `created_at`, `updated_at`) VALUES
(5, 'الدعم', 'Support', '\"نؤمن بتقديم دعم عملاء استثنائي. إذا كان لديك أي أسئلة أو تحتاج إلى مساعدة، فإن فريق الدعم المخصص لدينا متاح عبر قنوات متعددة. يمكنك التواصل معنا عبر البريد الإلكتروني أو الدردشة الحية أو الهاتف، وسنضمن أن تكون تجربتك مع MyMeetings سلسة وخالية من أي عقبات.\"', 'We believe in providing exceptional customer support. Should you have any questions or require assistance, our dedicated support team is available through various channels. Reach out via email, chat, or phone, and we will ensure your experience with MyMeetings is seamless.', '\"للمساعدة الإضافية، يُرجى التواصل مع فريق الدعم لدينا عبر البريد الإلكتروني: corgov@corgov.com.\"', 'For further assistance, contact our support team at corgov@corgov.com.', '1743180580_support.jpg', '2025-03-28 14:49:40', '2025-03-28 14:56:45');

-- --------------------------------------------------------

--
-- Table structure for table `trainings`
--

CREATE TABLE `trainings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `description_ar` varchar(255) NOT NULL,
  `description_en` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trainings`
--

INSERT INTO `trainings` (`id`, `title_ar`, `title_en`, `description_ar`, `description_en`, `image`, `created_at`, `updated_at`) VALUES
(2, 'العنوان هنا', 'Title Goes Here', 'الوصف هنا', 'Description goes here description goes here description goes here.', '1743014832.jpg', '2025-03-25 21:23:45', '2025-03-27 20:56:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'mohamed kamal', 'matcho1419@gmail.com', NULL, '$2y$12$RZWGrkvOUb0ijtLoCAPe/u816hwHV8loGXNA1RuwTW1TMzpLlntvq', NULL, '2025-03-22 17:36:07', '2025-03-22 17:36:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `dashboards`
--
ALTER TABLE `dashboards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `introductionbodies`
--
ALTER TABLE `introductionbodies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `introductionheads`
--
ALTER TABLE `introductionheads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leadership_news`
--
ALTER TABLE `leadership_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations_heads`
--
ALTER TABLE `locations_heads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offices_location_bodies`
--
ALTER TABLE `offices_location_bodies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ourlocation_head`
--
ALTER TABLE `ourlocation_head`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ourlocation_heads`
--
ALTER TABLE `ourlocation_heads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `our_location_bodies`
--
ALTER TABLE `our_location_bodies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `our_managements`
--
ALTER TABLE `our_managements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `our_resources`
--
ALTER TABLE `our_resources`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `our_services`
--
ALTER TABLE `our_services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `quick_links`
--
ALTER TABLE `quick_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `servicespagebodies`
--
ALTER TABLE `servicespagebodies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `servicespageheads`
--
ALTER TABLE `servicespageheads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sourcepagebodies`
--
ALTER TABLE `sourcepagebodies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sourcepageheads`
--
ALTER TABLE `sourcepageheads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supports`
--
ALTER TABLE `supports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trainings`
--
ALTER TABLE `trainings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dashboards`
--
ALTER TABLE `dashboards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `introductionbodies`
--
ALTER TABLE `introductionbodies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `introductionheads`
--
ALTER TABLE `introductionheads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leadership_news`
--
ALTER TABLE `leadership_news`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `locations_heads`
--
ALTER TABLE `locations_heads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `offices_location_bodies`
--
ALTER TABLE `offices_location_bodies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ourlocation_head`
--
ALTER TABLE `ourlocation_head`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ourlocation_heads`
--
ALTER TABLE `ourlocation_heads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `our_location_bodies`
--
ALTER TABLE `our_location_bodies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `our_managements`
--
ALTER TABLE `our_managements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `our_resources`
--
ALTER TABLE `our_resources`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `our_services`
--
ALTER TABLE `our_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quick_links`
--
ALTER TABLE `quick_links`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `servicespagebodies`
--
ALTER TABLE `servicespagebodies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `servicespageheads`
--
ALTER TABLE `servicespageheads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sourcepagebodies`
--
ALTER TABLE `sourcepagebodies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sourcepageheads`
--
ALTER TABLE `sourcepageheads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `supports`
--
ALTER TABLE `supports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `trainings`
--
ALTER TABLE `trainings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
