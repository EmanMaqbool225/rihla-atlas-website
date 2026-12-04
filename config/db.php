<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'ar';
$DIR  = $LANG === 'en' ? 'ltr' : 'rtl';

function t(string $ar, string $en): string {
    global $LANG;
    return $LANG === 'en' ? $en : $ar;
}

$DB_HOST = 'mysql-eman-pro.alwaysdata.net';
$DB_USER = 'eman-pro';
$DB_PASS = '';
$DB_NAME = 'eman-pro_rihla-atlas_db';

try {
    $pdoRoot = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(150) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            phone VARCHAR(60) DEFAULT '',
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS hero_slides (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title_ar VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            subtitle_ar TEXT,
            subtitle_en TEXT,
            landmark_code VARCHAR(30) DEFAULT 'SAU-ULA',
            btn_ar VARCHAR(100) DEFAULT 'احجز جولة الآن',
            btn_en VARCHAR(100) DEFAULT 'Book Guided Tour',
            image_path VARCHAR(500) NOT NULL,
            sort_order INT DEFAULT 1,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS landmarks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(30) NOT NULL UNIQUE,
            name_ar VARCHAR(200) NOT NULL,
            name_en VARCHAR(200) NOT NULL,
            country_ar VARCHAR(120) NOT NULL,
            country_en VARCHAR(120) NOT NULL,
            region VARCHAR(80) NOT NULL,
            era_ar VARCHAR(120) NOT NULL,
            era_en VARCHAR(120) NOT NULL,
            unesco_year INT DEFAULT 1982,
            image_url VARCHAR(500) NOT NULL,
            summary_ar TEXT,
            summary_en TEXT,
            highlights_ar TEXT,
            highlights_en TEXT,
            best_season_ar VARCHAR(100) DEFAULT 'الربيع والخريف',
            best_season_en VARCHAR(100) DEFAULT 'Spring & Autumn',
            tour_price_usd INT DEFAULT 180,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS tour_bookings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            booking_ref VARCHAR(30) NOT NULL UNIQUE,
            user_id INT NULL,
            landmark_code VARCHAR(30) NOT NULL,
            landmark_name VARCHAR(200) NOT NULL,
            visitor_name VARCHAR(150) NOT NULL,
            visitor_phone VARCHAR(60) NOT NULL,
            tour_date DATE NOT NULL,
            tour_time VARCHAR(40) NOT NULL,
            guests_count INT DEFAULT 2,
            guide_language VARCHAR(60) DEFAULT 'العربية / Arabic',
            total_usd INT DEFAULT 0,
            notes TEXT,
            status ENUM('confirmed', 'completed', 'cancelled') DEFAULT 'confirmed',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB;
    ");

    if ((int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)")
            ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'مدير منصة رحلة أطلس']);
    }

    // Demo Traveler Account (traveler@rihla.io / demo1234)
    $chkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chkUser->execute(['traveler@rihla.io']);
    $demoUserId = $chkUser->fetchColumn();
    if (!$demoUserId) {
        $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)")
            ->execute(['سالم الكواري — Salem Al-Kuwari', 'traveler@rihla.io', '+966 55 320 9911', password_hash('demo1234', PASSWORD_DEFAULT)]);
        $demoUserId = (int)$pdo->lastInsertId();
    }

    // Verified Wikimedia Commons High-Resolution Real Photographs of Each Specific World Monument
    $photos = [
        'YEM-SAN' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Old_City_of_Sana%27a_%2832609349664%29.jpg/1280px-Old_City_of_Sana%27a_%2832609349664%29.jpg',
        'SAU-ULA' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d3/Qasr_al-Farid%2C_Mada%27in_Salih_02.jpg/1280px-Qasr_al-Farid%2C_Mada%27in_Salih_02.jpg',
        'EGY-GIZ' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e3/Kheops-Pyramid.jpg/1280px-Kheops-Pyramid.jpg',
        'JOR-PTR' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/2f/Treasury_petra_crop.jpeg/1024px-Treasury_petra_crop.jpeg',
        'ITA-COL' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/de/Colosseo_2020.jpg/1280px-Colosseo_2020.jpg',
        'JPN-KYO' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0e/Kinkaku-ji_the_Golden_Temple_in_Kyoto_overlooking_the_lake_-_high_res.JPG/1280px-Kinkaku-ji_the_Golden_Temple_in_Kyoto_overlooking_the_lake_-_high_res.JPG',
        'PER-MAC' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/eb/Machu_Picchu%2C_Peru.jpg/1280px-Machu_Picchu%2C_Peru.jpg',
        'IND-TAJ' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/1d/Taj_Mahal_%28Edited%29.jpeg/1280px-Taj_Mahal_%28Edited%29.jpeg',
        'ESP-ALH' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/de/Dawn_Charles_V_Palace_Alhambra_Granada_Andalusia_Spain.jpg/1280px-Dawn_Charles_V_Palace_Alhambra_Granada_Andalusia_Spain.jpg',
        'GRC-ACR' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a7/The_Parthenon_in_Athens.jpg/1280px-The_Parthenon_in_Athens.jpg',
        'MAR-MRK' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/14/Koutoubia_Mosque_Marrakech.jpg/1280px-Koutoubia_Mosque_Marrakech.jpg',
        'CHN-WAL' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/23/The_Great_Wall_of_China_at_Jinshanling-edit.jpg/1280px-The_Great_Wall_of_China_at_Jinshanling-edit.jpg',
        'TUR-IST' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/22/Hagia_Sophia_Mars_2013.jpg/1280px-Hagia_Sophia_Mars_2013.jpg',
        'FRA-PAR' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/85/Tour_Eiffel_Wikimedia_Commons_%28cropped%29.jpg/1024px-Tour_Eiffel_Wikimedia_Commons_%28cropped%29.jpg',
        'ISL-REY' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/aa/Polarlicht_2.jpg/1280px-Polarlicht_2.jpg',
        'ARE-DXB' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/cc/Dubai_Skylines_at_night_%28Pexels_3787839%29.jpg/1280px-Dubai_Skylines_at_night_%28Pexels_3787839%29.jpg'
    ];

    // Seed 7 Auto-Rotating Panoramic Hero Slides (Real Monument Photos!)
    if ((int)$pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn() === 0) {
        $insS = $pdo->prepare("INSERT INTO hero_slides (title_ar, title_en, subtitle_ar, subtitle_en, landmark_code, btn_ar, btn_en, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $slidesData = [
            [
                'مدائن صالح والحِجر — واجهات الأنباط الصخرية في العلا',
                'Hegra (AlUla) — Monumental Nabataean Rock-Cut Wonders',
                'اكتشف عظمة النقوش الصخرية التي تعود للقرن الأول الميلادي واحجز جولتك السياحية مع مرشد معتمد.',
                'Explore 1st-century Nabataean sandstone facades in AlUla and book your guided heritage tour online.',
                'SAU-ULA', 'احجز جولة في العلا', 'Book AlUla Tour', $photos['SAU-ULA'], 1
            ],
            [
                'أهرامات الجيزة وأبو الهول — أعجوبة الحضارة المصرية الخالدة',
                'Great Pyramids of Giza & Sphinx — Ancient Wonder of the World',
                'شاهد أعظم صرح حجري في التاريخ واحجز موعد زيارتك وجولتك الإرشادية بكل سهولة.',
                'Experience the sole surviving wonder of the ancient world and schedule your private guided visit.',
                'EGY-GIZ', 'احجز جولة الأهرامات', 'Book Giza Tour', $photos['EGY-GIZ'], 2
            ],
            [
                'البتراء — المدينة الوردية المنحوتة في صخور الأردن',
                'Petra — The Rose-Red City Carved into Sandstone Cliffs',
                'اعبر ممر السيق المذهل إلى واجهة الخزنة الشهيرة وخطط رحلتك الثقافية الآن.',
                'Walk through the dramatic Siq gorge to the iconic Treasury facade and reserve your tour slot.',
                'JOR-PTR', 'احجز جولة البتراء', 'Book Petra Tour', $photos['JOR-PTR'], 3
            ],
            [
                'صنعاء القديمة التاريخية — ناطحات السحاب الطينية والقمريات',
                'Historic Old City of Sana’a — Ancient Tower Architecture',
                'مدينة عريقة يتجاوز عمرها 2,500 عام تشتهر بعمارتها الفريدة وأسواقها التاريخية.',
                'Over 2,500 years of living architectural heritage famed for multi-story rammed-earth towers.',
                'YEM-SAN', 'استكشف صنعاء القديمة', 'Explore Sana’a', $photos['YEM-SAN'], 4
            ],
            [
                'مدرج الكولوسيوم في روما — تحفة العمارة الرومانية',
                'The Colosseum of Rome — Icon of Classical Architecture',
                'تجوّل في أكبر مدرج أثري في العالم وتعرّف على تاريخه العريق مع حجز فوري للتذاكر والجولات.',
                'Step inside the grandest amphitheater of antiquity with instant guided tour reservations.',
                'ITA-COL', 'احجز جولة روما', 'Book Rome Tour', $photos['ITA-COL'], 5
            ],
            [
                'تاج محل في أغرا — أيقونة الرخام الأبيض في الهند',
                'Taj Mahal of Agra — Ivory Marble Masterpiece',
                'تأمل جمال القباب الرخامية والحدائق المتناظرة في أحد أشهر معالم التراث العالمي.',
                'Admire the symmetrical Makrana marble domes and gardens of this UNESCO World Heritage icon.',
                'IND-TAJ', 'احجز جولة تاج محل', 'Book Taj Mahal Tour', $photos['IND-TAJ'], 6
            ],
            [
                'قلعة ماتشو بيتشو — مدينة الإنكا فوق قمم الأنديز',
                'Machu Picchu — The Lost Inca Citadel in the Andes',
                'رحلة استثنائية إلى السحاب في بيرو لاستكشاف أسرار حضارة الإنكا.',
                'Journey high into the Peruvian Andes to explore the 15th-century stone citadel of the Incas.',
                'PER-MAC', 'احجز جولة ماتشو بيتشو', 'Book Peru Tour', $photos['PER-MAC'], 7
            ]
        ];
        foreach ($slidesData as $sl) {
            $insS->execute($sl);
        }
    }

    // Seed 16 Global Landmarks with Verified Real Monument Photographs
    if ((int)$pdo->query("SELECT COUNT(*) FROM landmarks")->fetchColumn() === 0) {
        $insL = $pdo->prepare("
            INSERT INTO landmarks (code, name_ar, name_en, country_ar, country_en, region, era_ar, era_en, unesco_year, image_url, summary_ar, summary_en, highlights_ar, highlights_en, best_season_ar, best_season_en, tour_price_usd)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $places = [
            ['YEM-SAN', 'صنعاء القديمة التاريخية', 'Historic Old City of Sana’a', 'اليمن', 'Yemen', 'Middle East', 'أكثر من 2,500 عام', 'Over 2,500 Years Old', 1986, $photos['YEM-SAN'], 'واحدة من أقدم المدن المأهولة باستمرار في العالم، تشتهر بمبانيها البرجية المزينة بالزخارف الجصية البيضاء والقمريات الملونة.', 'One of the oldest continuously inhabited cities on Earth, famed for multi-story tower houses adorned with white gypsum friezes.', 'باب اليمن، الجامع الكبير، الأسواق التاريخية، وعمارة القمريات.', 'Bab al-Yaman, Great Mosque, historic souks, and Qamariya stained glass.', 'أكتوبر – أبريل', 'October – April', 120],
            ['SAU-ULA', 'مدائن صالح والحِجر الأثرية', 'Hegra (AlUla) Rock-Cut Tombs', 'السعودية', 'Saudi Arabia', 'Middle East', 'القرن الأول الميلادي', '1st Century AD', 2008, $photos['SAU-ULA'], 'أكبر موقع محفوظ لحضارة الأنباط جنوب البتراء، يضم أكثر من 110 واجهات صخرية منحوتة بدقة وسط صحراء العلا.', 'The largest conserved site of the Nabataean civilization south of Petra, featuring over 110 rock-cut facades in AlUla.', 'قصر الفريد، جبل إثلب، جبل الفيل، والبلدة القديمة في العلا.', 'Qasr al-Farid, Jabal Ithlib, Elephant Rock, and AlUla Old Town.', 'نوفمبر – مارس', 'November – March', 190],
            ['EGY-GIZ', 'أهرامات الجيزة وأبو الهول', 'Great Pyramids of Giza & Sphinx', 'مصر', 'Egypt', 'Africa', '2580 – 2560 ق.م', '2580 – 2560 BC', 1979, $photos['EGY-GIZ'], 'الأعجوبة الوحيدة الباقية من عجائب الدنيا السبع القديمة، تشهد على عبقرية الهندسة المعمارية المصرية.', 'The sole surviving wonder of the ancient world, showcasing extraordinary monumental limestone engineering.', 'هرم خوفو الأكبر، هرم خفرع، تمثال أبو الهول، ومتحف مركب الشمس.', 'Great Pyramid of Khufu, Khafre, Great Sphinx, and Solar Boat Museum.', 'أكتوبر – أبريل', 'October – April', 140],
            ['JOR-PTR', 'المدينة الوردية — البتراء', 'Petra — The Rose-Red City', 'الأردن', 'Jordan', 'Middle East', '312 قبل الميلاد', '312 BC', 1985, $photos['JOR-PTR'], 'مدينة منحوتة بالكامل في المنحدرات الصخرية الوردية، تضم الخزنة الشهيرة والدير ونظام قنوات المياه النبطي.', 'A breathtaking archaeological city carved directly into rose-colored sandstone cliffs, famous for the Treasury and Monastery.', 'ممر السيق، الخزنة، المسرح النبطي، والدير.', 'The Siq Gorge, Al-Khazneh (Treasury), Nabataean Theater, and Ad-Deir.', 'مارس – مايو', 'March – May', 160],
            ['ITA-COL', 'مدرج الكولوسيوم — روما', 'The Colosseum of Rome', 'إيطاليا', 'Italy', 'Europe', '70 – 80 ميلادية', '70 – 80 AD', 1980, $photos['ITA-COL'], 'أكبر مدرج حجري في التاريخ الروماني، يتسع لـ 50,000 متفرج ويمثل أيقونة الهندسة المعمارية الأوروبية.', 'The largest standing amphitheater ever built, accommodating 50,000 spectators in the heart of Rome.', 'ساحة المصارعين، الأقواس الرومانية، والمنتدى الروماني المجاور.', 'Arena floor, travertine arcades, and the adjacent Roman Forum.', 'أبريل – يونيو', 'April – June', 175],
            ['JPN-KYO', 'المعبد الذهبي — كيوتو', 'Kinkaku-ji Golden Pavilion, Kyoto', 'اليابان', 'Japan', 'Asia', '1397 ميلادية', '1397 AD', 1994, $photos['JPN-KYO'], 'جناح إمبراطوري مغطى بأوراق الذهب الخالص يطل على بحيرة عاكسة وسط حدائق يابانية ساحرة في كيوتو.', 'A Zen Buddhist pavilion covered in pure gold leaf overlooking a serene mirror pond in Kyoto.', 'الجناح الذهبي، حدائق التأمل اليابانية، وحي غيون التاريخي.', 'Golden Pavilion, Zen reflection gardens, and historic Gion district.', 'مارس – مايو', 'March – May', 210],
            ['PER-MAC', 'قلعة ماتشو بيتشو — الإنكا', 'Machu Picchu Citadel', 'بيرو', 'Peru', 'Americas', 'القرن الخامس عشر', '15th Century AD', 1983, $photos['PER-MAC'], 'مدينة الإنكا المفقودة فوق قمم جبال الأنديز على ارتفاع 2,430 متراً، مبنية بأحجار جرانيتية متداخلة بإحكام.', 'The 15th-century Inca citadel perched at 2,430 meters in the Andes, famed for dry-stone granite walls.', 'معبد الشمس، حجر إنتيهواتانا الفلكي، والمدرجات الزراعية.', 'Temple of the Sun, Intihuatana stone, and Andean agricultural terraces.', 'مايو – سبتمبر', 'May – September', 240],
            ['IND-TAJ', 'تاج محل — أغرا', 'Taj Mahal of Agra', 'الهند', 'India', 'Asia', '1632 – 1653 م', '1632 – 1653 AD', 1983, $photos['IND-TAJ'], 'أيقونة العمارة المغولية المصنوعة من الرخام الأبيض العاجي المرصع بالأحجار الكريمة وشبه الكريمة.', 'An ivory-white marble mausoleum famed for symmetrical gardens, towering minarets, and gemstone inlays.', 'القبة الرخامية الرئيسية، المآذن الأربع، وحدائق شارباغ.', 'Central marble dome, four minarets, and Charbagh gardens.', 'أكتوبر – مارس', 'October – March', 130],
            ['ESP-ALH', 'قصر الحمراء — غرناطة', 'Alhambra Palace of Granada', 'إسبانيا', 'Spain', 'Europe', 'القرن الثالث عشر', '13th Century AD', 1984, $photos['ESP-ALH'], 'تحفة العمارة الأندلسية الإسلامية بزخارفها الهندسية المذهلة، بهو السباع، وحدائق جنة العريف.', 'A masterpiece of Moorish-Andalusian architecture renowned for arabesque stucco, Court of the Lions, and Generalife.', 'بهو السباع، قصر السفراء، وحدائق جنة العريف.', 'Court of the Lions, Hall of Ambassadors, and Generalife Gardens.', 'أبريل – أكتوبر', 'April – October', 165],
            ['GRC-ACR', 'أكروبوليس أثينا والبارثينون', 'Acropolis & Parthenon of Athens', 'اليونان', 'Greece', 'Europe', 'القرن الخامس ق.م', '5th Century BC', 1987, $photos['GRC-ACR'], 'مهد الحضارة الكلاسيكية والفلسفة، يتربع على تلة صخرية تطل على مدينة أثينا بأعمدة الرخام الأبيض.', 'The monumental citadel of ancient Athens crowned by the marble Parthenon overlooking the city.', 'معبد البارثينون، معبد إرخثيون، ومسرح ديونيسوس.', 'The Parthenon, Erechtheion porch, and Theater of Dionysus.', 'مايو – أكتوبر', 'May – October', 155],
            ['MAR-MRK', 'جامع الكتبية والمدينة العتيقة — مراكش', 'Koutoubia & Medina of Marrakech', 'المغرب', 'Morocco', 'Africa', '1147 ميلادية', '1147 AD', 1985, $photos['MAR-MRK'], 'المدينة الحمراء الساحرة بأسواقها التاريخية، مئذنة الكتبية الشامخة، وقصر الباهية والرياض الأندلسية.', 'The iconic Red City famed for the Koutoubia minaret, Bahia Palace, zellij courtyards, and vibrant souks.', 'مئذنة الكتبية، ساحة جامع الفنا، وقصر الباهية.', 'Koutoubia Minaret, Jemaa el-Fnaa, and Bahia Palace.', 'مارس – مايو', 'March – May', 115],
            ['CHN-WAL', 'سور الصين العظيم', 'The Great Wall of China', 'الصين', 'China', 'Asia', 'القرن السابع ق.م', '7th Century BC', 1987, $photos['CHN-WAL'], 'أطول صرح دفاعي وهندسي في تاريخ البشرية يمتد لأكثر من 21,000 كيلومتر عبر قمم الجبال.', 'The longest man-made architectural wonder in history, stretching over 21,000 km across rugged ridges.', 'مقطع جينشانلينغ وبادالينغ، أبراج المراقبة، والحصون الجبلية.', 'Jinshanling & Badaling sections, watchtowers, and mountain fortresses.', 'سبتمبر – نوفمبر', 'September – November', 195],
            ['TUR-IST', 'آيا صوفيا التاريخية — إسطنبول', 'Hagia Sophia & Historic Istanbul', 'تركيا', 'Turkey', 'Europe', '537 ميلادية', '537 AD', 1985, $photos['TUR-IST'], 'ملتقى القارتين آسيا وأوروبا على مضيق البوسفور، يضم قباب آيا صوفيا الشاهقة وقصر توبكابي.', 'Where Europe meets Asia across the Bosphorus, showcasing monumental domes and imperial palaces.', 'القبة المركزية لآيا صوفيا، الفسيفساء التاريخية، وميدان السلطان أحمد.', 'Central dome of Hagia Sophia, mosaics, and Sultanahmet Square.', 'أبريل – يونيو', 'April – June', 135],
            ['FRA-PAR', 'برج إيفل وضفاف السين — باريس', 'Eiffel Tower & Paris Seine', 'فرنسا', 'France', 'Europe', '1889 ميلادية', '1889 AD', 1979, $photos['FRA-PAR'], 'أشهر معلم معماري في باريس بارتفاع 330 متراً، يطل على نهر السين وحدائق شون دو مارس.', 'Paris’s iconic 330-meter wrought-iron lattice tower overlooking the River Seine and Champ de Mars.', 'الطوابق الثلاثة لبرج إيفل، جسر ألكسندر الثالث، ومتحف اللوفر.', 'Eiffel Tower observation decks, Pont Alexandre III, and the Louvre.', 'مايو – سبتمبر', 'May – September', 220],
            ['ISL-REY', 'الشفق القطبي والشلالات — آيسلندا', 'Northern Lights & Highlands, Iceland', 'آيسلندا', 'Iceland', 'Europe', 'تراث طبيعي وجيولوجي', 'Geological Heritage', 2004, $photos['ISL-REY'], 'أرض الجليد والنار حيث تتلألأ أضواء الشفق القطبي الزمردية فوق الشلالات البركانية والينابيع الحارة.', 'Land of fire and ice where emerald Northern Lights dance above volcanic waterfalls and geysers.', 'منتزه ثينغفيلير الوطني، شلال غولفوس، والبحيرة الزرقاء.', 'Thingvellir National Park, Gullfoss Waterfall, and Blue Lagoon.', 'سبتمبر – مارس', 'September – March', 260],
            ['ARE-DXB', 'أفق دبي المعماري وبرج خليفة', 'Dubai Architectural Skyline & Burj Khalifa', 'الإمارات', 'United Arab Emirates', 'Middle East', 'أيقونة العمارة الحديثة', 'Modern Architectural Icon', 2010, $photos['ARE-DXB'], 'أطول ناطحة سحاب في العالم بارتفاع 828 متراً وسط داون تاون دبي والنوافير الراقصة.', 'The world’s tallest skyscraper at 828 meters surrounded by Downtown Dubai and choreographed fountains.', 'قمة برج خليفة، نافورة دبي، وحي الفهيدي التاريخي.', 'At The Top Burj Khalifa, Dubai Fountain, and Al Fahidi District.', 'نوفمبر – مارس', 'November – March', 185]
        ];

        foreach ($places as $pl) {
            $insL->execute($pl);
        }
    }

    // Seed Sample Tour Booking for Demo Traveler
    if ((int)$pdo->query("SELECT COUNT(*) FROM tour_bookings")->fetchColumn() === 0) {
        $tomorrow = date('Y-m-d', strtotime('+3 days'));
        $pdo->prepare("INSERT INTO tour_bookings (booking_ref, user_id, landmark_code, landmark_name, visitor_name, visitor_phone, tour_date, tour_time, guests_count, guide_language, total_usd, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')")
            ->execute(['RHL-401', $demoUserId, 'SAU-ULA', 'مدائن صالح والحِجر الأثرية — Hegra (AlUla)', 'سالم الكواري — Salem Al-Kuwari', '+966 55 320 9911', $tomorrow, '09:30 AM', 2, 'العربية / Arabic', 380, 'جولة صباحية شاملة زيارة قصر الفريد']);
    }

    $defaults = [
        'site_name' => 'رحلة أطلس | Rihla World Heritage & Tour Booking',
        'slider_interval_ms' => '4200'
    ];
    $setStmt = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setStmt->execute([$k, $v]);
    }

} catch (PDOException $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}

function getSetting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? (string)$val : $default;
}
