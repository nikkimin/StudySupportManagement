<?php
$roadmap = $roadmap ?? [];

// Cấu hình thông tin chi tiết lộ trình nội bộ cho 8 khóa học
$courseDetails = [
    4 => [ // IELTS BEGINNER
        'badge_label' => 'Nấc thang 01',
        'theme_color' => '#F49819',
        'gradient' => 'linear-gradient(135deg, #F49819 0%, #F8C377 100%)',
        'icon' => 'fa-seedling',
        'subtitle' => 'Xây dựng gốc rễ - Chuẩn hóa ngữ âm IPA & Ngữ pháp nền tảng',
        'summary' => 'Khóa học thiết kế chuyên biệt cho người mất gốc hoặc mới bắt đầu. Giúp lấy lại phản xạ căn bản, phát âm chuẩn 44 âm IPA và củng cố toàn bộ ngữ pháp cốt lõi.',
        'highlights' => [
            'Chuẩn hóa 44 âm quốc tế IPA, khắc phục triệt để lỗi mất âm đuôi và phát âm sai.',
            'Lấy lại toàn bộ 6 thì căn bản và trật tự cấu trúc câu đơn, câu ghép.',
            'Nạp 600+ từ vựng thông dụng theo 10 chủ đề đời sống thường nhật.',
            'Hình thành phản xạ nghe và trả lời tự tin các câu hỏi giao tiếp cơ bản.'
        ],
        'phases' => [
            [
                'phase' => 'Chặng 1.1',
                'title' => 'Chuẩn hóa 44 âm IPA & Ngữ điệu',
                'time' => 'Buổi 1 - 5',
                'icon' => 'fa-microphone-lines',
                'desc' => 'Học phát âm chuẩn nguyên âm, phụ âm, quy tắc đánh trọng âm từ và nối âm cơ bản. Chỉnh khẩu hình 1:1 cùng giáo viên.'
            ],
            [
                'phase' => 'Chặng 1.2',
                'title' => 'Ngữ pháp Cốt lõi & Cấu trúc câu',
                'time' => 'Buổi 6 - 10',
                'icon' => 'fa-spell-check',
                'desc' => 'Hệ thống 6 thì quan trọng nhất, các thành phần câu (S-V-O), mạo từ, giới từ và cách ghép câu không bị sai ngữ pháp.'
            ],
            [
                'phase' => 'Chặng 1.3',
                'title' => 'Từ vựng & Phản xạ giao tiếp',
                'time' => 'Buổi 11 - 15',
                'icon' => 'fa-comments',
                'desc' => 'Nạp 600+ từ vựng thuộc 10 chủ đề quen thuộc (Gia đình, Bản thân, Sở thích, Mua sắm...), phản xạ hỏi - đáp tức thì.'
            ],
            [
                'phase' => 'Chặng 1.4',
                'title' => 'Tổng ôn & Đánh giá năng lực',
                'time' => 'Buổi 16 - 17',
                'icon' => 'fa-award',
                'desc' => 'Kiểm tra phát âm và bài test tổng hợp từ vựng - ngữ pháp. Tư vấn định hướng chuẩn bị bước lên Pre-IELTS.'
            ]
        ]
    ],
    5 => [ // PRE-IELTS
        'badge_label' => 'Nấc thang 02',
        'theme_color' => '#E65C00',
        'gradient' => 'linear-gradient(135deg, #E65C00 0%, #F9D423 100%)',
        'icon' => 'fa-leaf',
        'subtitle' => 'Tiếp cận format thi IELTS - Phát triển Nghe & Đọc học thuật',
        'summary' => 'Xây dựng vốn từ vựng và ngữ pháp học thuật nền tảng, làm quen với cấu trúc đề thi IELTS 4 kỹ năng và các dạng bài Nghe - Đọc sơ cấp.',
        'highlights' => [
            'Làm quen cấu trúc đề thi 4 kỹ năng IELTS chuẩn quốc tế.',
            'Luyện kỹ năng Skimming (đọc lướt lấy ý chính) và Scanning (quét tìm dữ liệu).',
            'Chiến thuật xử lý Listening Part 1: Điền thông tin tên, số điện thoại, ngày tháng.',
            'Tích lũy 1,000 từ vựng nền tảng học thuật thường gặp trong đề thi.'
        ],
        'phases' => [
            [
                'phase' => 'Chặng 2.1',
                'title' => 'Nhập môn IELTS & Cấu trúc đề thi',
                'time' => 'Buổi 1 - 7',
                'icon' => 'fa-compass',
                'desc' => 'Khám phá tổng quan format 4 kỹ năng IELTS, tiêu chí chấm điểm và phương pháp học từ vựng học thuật theo gốc từ (Root words).'
            ],
            [
                'phase' => 'Chặng 2.2',
                'title' => 'Kỹ năng Listening Part 1 & Nghe số liệu',
                'time' => 'Buổi 8 - 14',
                'icon' => 'fa-headphones-simple',
                'desc' => 'Bắt kịp tốc độ người bản xứ khi đọc số, họ tên, địa chỉ, ngày giờ. Xử lý các bẫy thường gặp trong form-filling.'
            ],
            [
                'phase' => 'Chặng 2.3',
                'title' => 'Kỹ năng Reading cơ bản & Từ vựng theo chủ đề',
                'time' => 'Buổi 15 - 21',
                'icon' => 'fa-book-open-reader',
                'desc' => 'Phương pháp Skimming và Scanning trong đoạn văn ngắn. Làm quen dạng bài True/False/Not Given mức độ cơ bản.'
            ],
            [
                'phase' => 'Chặng 2.4',
                'title' => 'Luyện phản xạ Nói & Progress Test',
                'time' => 'Buổi 22 - 27',
                'icon' => 'fa-chart-line',
                'desc' => 'Tập trả lời các câu hỏi giới thiệu bản thân trôi chảy. Thi Progress Test giữa và cuối khóa để đo lường mức tăng band.'
            ]
        ]
    ],
    6 => [ // IELTS FRESHMAN
        'badge_label' => 'Nấc thang 03',
        'theme_color' => '#E052A0',
        'gradient' => 'linear-gradient(135deg, #E052A0 0%, #F1A7C4 100%)',
        'icon' => 'fa-book-open',
        'subtitle' => 'Bứt phá band điểm 3.5 - Khởi đầu toàn diện 4 kỹ năng',
        'summary' => 'Tiếp cận 4 kỹ năng IELTS ở mức độ sơ cấp. Tập trung phản xạ Nghe, kỹ năng Skimming & Scanning trong Đọc và làm quen Viết câu phức, Nói theo chủ đề.',
        'highlights' => [
            'Làm chủ Listening Part 1 & Part 2 với các dạng bài Form Completion, Multiple Choice.',
            'Reading Passage 1: Nắm chắc kỹ thuật tìm từ khóa đồng nghĩa (Paraphrasing).',
            'Speaking Part 1: Trả lời tự nhiên theo cấu trúc Point - Reason - Example.',
            'Writing Task 1: Học cách đọc biểu đồ cơ bản và viết câu mô tả xu hướng.'
        ],
        'phases' => [
            [
                'phase' => 'Chặng 3.1',
                'title' => 'Listening Part 1 - 2 & Dạng trắc nghiệm',
                'time' => 'Buổi 1 - 5',
                'icon' => 'fa-volume-high',
                'desc' => 'Xử lý các đoạn hội thoại thực tế, nhận diện bẫy gây nhiễu (distractors) và trả lời dạng trắc nghiệm 3 lựa chọn.'
            ],
            [
                'phase' => 'Chặng 3.2',
                'title' => 'Reading Passage 1 & Kỹ thuật Paraphrase',
                'time' => 'Buổi 6 - 10',
                'icon' => 'fa-magnifying-glass-chart',
                'desc' => 'Chinh phục dạng bài Short-answer questions, Note completion và xây dựng bảng từ đồng nghĩa (Keyword Table).'
            ],
            [
                'phase' => 'Chặng 3.3',
                'title' => 'Speaking Part 1 & Mở rộng câu trả lời',
                'time' => 'Buổi 11 - 15',
                'icon' => 'fa-user-tie',
                'desc' => 'Luyện phản xạ các chủ đề: Hobbies, Hometown, Studies, Family. Khắc phục thói quen trả lời cụt lủn Yes/No.'
            ],
            [
                'phase' => 'Chặng 3.4',
                'title' => 'Writing Task 1: Xu hướng & Tổng quan',
                'time' => 'Buổi 16 - 20',
                'icon' => 'fa-pen-nib',
                'desc' => 'Nắm vững từ vựng tăng giảm, cấu trúc câu mô tả biến thiên số liệu và cách viết Overview chuẩn band điểm.'
            ]
        ]
    ],
    7 => [ // IELTS SOPHOMORE
        'badge_label' => 'Nấc thang 04',
        'theme_color' => '#B91372',
        'gradient' => 'linear-gradient(135deg, #6B0F1A 0%, #B91372 100%)',
        'icon' => 'fa-pen-fancy',
        'subtitle' => 'Chinh phục mốc 4.5 - Nâng cao kỹ thuật tư duy và giải đề',
        'summary' => 'Bứt phá band điểm trung cấp, nắm vững chiến lược làm bài Nghe Section 1-2, Đọc Passage 1, hoàn thiện Nói Part 1 và Viết Task 1 hoàn chỉnh.',
        'highlights' => [
            'Listening: Làm chủ dạng bài bản đồ (Map/Plan labelling) và nối thông tin (Matching).',
            'Reading: Chiến thuật Matching Headings và Matching Information trong Passage 2.',
            'Speaking: Hoàn thiện Part 1 và phát triển dàn bài Part 2 trong 1 phút chuẩn bị.',
            'Writing: Thành thạo toàn bộ các dạng biểu đồ Task 1 và làm quen Task 2 Opinion.'
        ],
        'phases' => [
            [
                'phase' => 'Chặng 4.1',
                'title' => 'Listening: Bản đồ & Định hướng phương vị',
                'time' => 'Buổi 1 - 5',
                'icon' => 'fa-map-location-dot',
                'desc' => 'Nắm trọn từ vựng chỉ phương hướng, vị trí và chiến thuật theo dõi tín hiệu người nói không bị lạc đề.'
            ],
            [
                'phase' => 'Chặng 4.2',
                'title' => 'Reading: Matching Headings & Summary',
                'time' => 'Buổi 6 - 10',
                'icon' => 'fa-file-lines',
                'desc' => 'Phương pháp phân tích ý chính đoạn văn, nhận diện câu Topic Sentence và đối chiếu tiêu đề chính xác.'
            ],
            [
                'phase' => 'Chặng 4.3',
                'title' => 'Speaking Part 2: Tư duy triển khai ý',
                'time' => 'Buổi 11 - 15',
                'icon' => 'fa-person-chalkboard',
                'desc' => 'Kỹ năng tận dụng tối đa 1 phút Take Note theo công thức WH-questions và cách duy trì bài nói 1.5 - 2 phút liên tục.'
            ],
            [
                'phase' => 'Chặng 4.4',
                'title' => 'Writing Task 1 hoàn chỉnh & Nhập môn Task 2',
                'time' => 'Buổi 16 - 20',
                'icon' => 'fa-feather-pointed',
                'desc' => 'Hoàn thành bài viết Task 1 trong 20 phút. Làm quen cấu trúc 4 đoạn bài văn Task 2 dạng Agree/Disagree.'
            ]
        ]
    ],
    8 => [ // IELTS JUNIOR
        'badge_label' => 'Nấc thang 05',
        'theme_color' => '#8E2DE2',
        'gradient' => 'linear-gradient(135deg, #4A00E0 0%, #8E2DE2 100%)',
        'icon' => 'fa-headphones',
        'subtitle' => 'Bứt phá 5.5 - Tăng tốc tư duy phản biện và từ vựng chuyên đề',
        'summary' => 'Nâng cấp toàn diện 4 kỹ năng lên mức độc lập. Luyện sâu Writing Task 1 và mở rộng Task 2, mở rộng từ vựng Collocation và Topic-based Vocabulary.',
        'highlights' => [
            'Listening Part 3 & 4: Nắm bắt thảo luận nhóm học thuật và bài giảng khoa học.',
            'Reading Passage 2 & 3: Luyện tốc độ đọc 20 phút/đoạn, kiểm soát bẫy Yes/No/Not Given.',
            'Speaking: Vận dụng phương pháp A.R.E.A (Answer - Reason - Example - Alternative).',
            'Writing Task 2: Làm chủ các dạng Discussion, Problem-Solution, và Causes-Effects.'
        ],
        'phases' => [
            [
                'phase' => 'Chặng 5.1',
                'title' => 'Listening Part 3 - 4 Chuyên sâu',
                'time' => 'Buổi 1 - 7',
                'icon' => 'fa-podcast',
                'desc' => 'Xử lý các bài giảng học thuật đại học, nắm bắt thái độ/quan điểm của nhiều diễn giả cùng lúc.'
            ],
            [
                'phase' => 'Chặng 5.2',
                'title' => 'Reading Passage 2 - 3 & Quản trị thời gian',
                'time' => 'Buổi 8 - 15',
                'icon' => 'fa-stopwatch',
                'desc' => 'Chiến thuật phân bổ thời gian hiệu quả, phân biệt rạch ròi Not Given vs False/No và bài tập dịch hiểu sâu.'
            ],
            [
                'phase' => 'Chặng 5.3',
                'title' => 'Writing Task 2: Tư duy logic & Lập luận',
                'time' => 'Buổi 16 - 23',
                'icon' => 'fa-brain',
                'desc' => 'Xây dựng ngân hàng ý tưởng (Idea Bank) cho 8 chủ đề lớn: Giáo dục, Môi trường, Công nghệ, Y tế...'
            ],
            [
                'phase' => 'Chặng 5.4',
                'title' => 'Speaking Part 2 & 3: Phản xạ chuyên sâu',
                'time' => 'Buổi 24 - 30',
                'icon' => 'fa-chalkboard-user',
                'desc' => 'Luyện nói chuyên sâu với trợ giảng 1:1, mở rộng câu trả lời trừu tượng ở Part 3 và thi thử Mock Test toàn diện.'
            ]
        ]
    ],
    9 => [ // IELTS SENIOR
        'badge_label' => 'Nấc thang 06',
        'theme_color' => '#16538E',
        'gradient' => 'linear-gradient(135deg, #0F2027 0%, #203A43 50%, #2C5364 100%)',
        'icon' => 'fa-comments',
        'subtitle' => 'Cán đích 6.5 - Mức điểm vàng du học & tốt nghiệp đại học',
        'summary' => 'Chinh phục mục tiêu 6.5 - mức điểm vàng mở rộng cơ hội học tập và sự nghiệp. Làm chủ dạng đề khó, tư duy phản biện trong Writing Task 2 và Speaking lưu loát.',
        'highlights' => [
            'Listening & Reading: Tối ưu điểm số đạt band 7.0+ để kéo tổng điểm Overall lên 6.5.',
            'Writing: Nâng tầm từ vựng C1, cấu trúc câu phức đảo ngữ, liên kết mạch lạc (Cohesion 7.0).',
            'Speaking Part 3: Phản xạ nhanh các câu hỏi xã hội hóc búa, phong thái tự tin bản lĩnh.',
            'Luyện đề trực tiếp từ bộ Cambridge IELTS mới nhất với áp lực phòng thi thật.'
        ],
        'phases' => [
            [
                'phase' => 'Chặng 6.1',
                'title' => 'Mastering Listening: Xóa bỏ bẫy Distractors',
                'time' => 'Buổi 1 - 9',
                'icon' => 'fa-bullseye',
                'desc' => 'Luyện nghe tốc độ 1.25x, xử lý các đoạn văn nói nhanh, nhiều thành ngữ và giọng đọc đa dạng (Úc, New Zealand, Canada).'
            ],
            [
                'phase' => 'Chặng 6.2',
                'title' => 'Reading Thần tốc & Nâng cao vốn từ C1',
                'time' => 'Buổi 10 - 18',
                'icon' => 'fa-bolt',
                'desc' => 'Đọc hiểu sâu các bài báo khoa học (The Economist, National Geographic), rèn luyện phản xạ phát hiện từ đồng nghĩa tức thì.'
            ],
            [
                'phase' => 'Chặng 6.3',
                'title' => 'Writing Task 2: Luận điểm thuyết phục & Cohesion',
                'time' => 'Buổi 19 - 27',
                'icon' => 'fa-pen-fancy',
                'desc' => 'Thực hành viết các bài luận chuyên sâu, sửa bài chi tiết 1:1 theo 4 tiêu chí chấm điểm của Hội đồng thi Anh (British Council).'
            ],
            [
                'phase' => 'Chặng 6.4',
                'title' => 'Speaking Part 3 & Cambridge Mock Test full',
                'time' => 'Buổi 28 - 35',
                'icon' => 'fa-clipboard-check',
                'desc' => 'Thi thử 3 lượt Mock Test toàn diện trên hệ thống máy tính và phòng phỏng vấn 1:1 mô phỏng y hệt ngày thi thật.'
            ]
        ]
    ],
    10 => [ // IELTS EXPERT
        'badge_label' => 'Nấc thang 07',
        'theme_color' => '#11998E',
        'gradient' => 'linear-gradient(135deg, #11998E 0%, #38EF7D 100%)',
        'icon' => 'fa-bolt',
        'subtitle' => 'Chạm mốc 7.0 - Làm chủ ngôn ngữ học thuật đỉnh cao',
        'summary' => 'Khóa học nâng cao dành cho học viên muốn bứt phá lên 7.0+. Tinh chỉnh phát âm, độ trôi chảy, sử dụng ngữ pháp cao cấp và kỹ năng Paraphrasing đỉnh cao.',
        'highlights' => [
            'Listening & Reading mục tiêu 8.0+: Chiến lược làm đúng 35/40 câu ổn định.',
            'Writing: Tư duy lập luận đa chiều, Paraphrasing tinh tế, loại bỏ hoàn toàn lỗi ngữ pháp vụn vặt.',
            'Speaking: Diễn đạt bằng Idiomatic Vocabulary tự nhiên, nhịp điệu và ngữ điệu tự tin như người bản xứ.',
            'Coaching 1:1 cùng Chuyên gia / Cựu giám khảo chấm thi để sửa từng lỗi nhỏ.'
        ],
        'phases' => [
            [
                'phase' => 'Chặng 7.1',
                'title' => 'Max Score Listening & Reading (8.0+)',
                'time' => 'Buổi 1 - 5',
                'icon' => 'fa-star',
                'desc' => 'Chiến thuật đạt điểm tuyệt đối ở các phần dễ và làm chủ những câu hỏi phân loại thí sinh trong Passage 3 & Section 4.'
            ],
            [
                'phase' => 'Chặng 7.2',
                'title' => 'Writing Task 1 & 2: Ngôn ngữ học thuật sắc sảo',
                'time' => 'Buổi 6 - 10',
                'icon' => 'fa-file-signature',
                'desc' => 'Nâng cấp Lexical Resource và Grammatical Range lên mức Band 7.0 - 8.0, ứng dụng lập luận phản biện biện chứng.'
            ],
            [
                'phase' => 'Chặng 7.3',
                'title' => 'Speaking: Phong thái & Tự nhiên hóa ngôn từ',
                'time' => 'Buổi 11 - 15',
                'icon' => 'fa-microphone',
                'desc' => 'Thực chiến cùng giáo viên bản xứ, hoàn thiện khả năng xử lý chủ đề trừu tượng (Nghệ thuật, Triết học, Tâm lý học).'
            ],
            [
                'phase' => 'Chặng 7.4',
                'title' => 'Mô phỏng kỳ thi thật & Đánh giá chuyên gia',
                'time' => 'Buổi 16 - 20',
                'icon' => 'fa-certificate',
                'desc' => 'Chuỗi đề thi dự đoán sát thực tế nhất. Nhận xét phân tích chiến thuật chi tiết từ Cựu giám khảo.'
            ]
        ]
    ],
    11 => [ // IELTS MASTER
        'badge_label' => 'Nấc thang 08',
        'theme_color' => '#2563EB',
        'gradient' => 'linear-gradient(135deg, #3A7BD5 0%, #3A6073 100%)',
        'icon' => 'fa-crown',
        'subtitle' => 'Đạt chuẩn 7.5+ - Xuất sắc toàn diện & Sẵn sàng học bổng quốc tế',
        'summary' => 'Cán đích band điểm xuất sắc 7.5+. Luyện đề thi thực tế (Cambridge mới nhất), phân tích lỗi sai chi tiết, chiến thuật quản lý thời gian và bí quyết đạt điểm tối đa.',
        'highlights' => [
            'Giải mã các đề thi khó nhất trong lịch sử Cambridge và Forecast thi thật gần đây.',
            'Writing Band 7.5 - 8.0: Văn phong học thuật chuẩn mực của các bài báo nghiên cứu quốc tế.',
            'Speaking Band 8.0: Tốc độ phản xạ tức thì, tư duy phản biện sắc bén và làm chủ hoàn toàn câu chuyện.',
            'Hỗ trợ chiến lược tâm lý phòng thi và quản lý năng lượng thi đấu.'
        ],
        'phases' => [
            [
                'phase' => 'Chặng 8.1',
                'title' => 'Forecast Đề Thi Thực Tế Mới Nhất',
                'time' => 'Buổi 1 - 5',
                'icon' => 'fa-fire',
                'desc' => 'Phân tích trọn bộ đề thi thực tế tại các IDP/BC trong quý hiện tại và luyện tập các dạng đề mới xuất hiện.'
            ],
            [
                'phase' => 'Chặng 8.2',
                'title' => 'Writing Masterclass: Chinh phục Band 8.0',
                'time' => 'Buổi 6 - 10',
                'icon' => 'fa-feather',
                'desc' => 'Rèn luyện khả năng lập luận sắc sảo, cấu trúc bài viết độc đáo, tính liên kết thượng thừa không phụ thuộc từ nối sáo rỗng.'
            ],
            [
                'phase' => 'Chặng 8.3',
                'title' => 'Speaking Masterclass: Giao tiếp học thuật đỉnh cao',
                'time' => 'Buổi 11 - 15',
                'icon' => 'fa-trophy',
                'desc' => 'Luyện tư duy phản xạ không độ trễ, thảo luận chuyên sâu các vấn đề vĩ mô toàn cầu với chuyên gia.'
            ],
            [
                'phase' => 'Chặng 8.4',
                'title' => 'Coaching 1:1 & Kiểm tra mô phỏng độc quyền',
                'time' => 'Buổi 16 - 20',
                'icon' => 'fa-gem',
                'desc' => 'Hoàn thiện hồ sơ năng lực, thi thử áp lực cao và sẵn sàng tự tin bước vào kỳ thi thật để giành band điểm ước mơ.'
            ]
        ]
    ]
];

// Helper lấy thông tin mở rộng của khóa học
if (!function_exists('getCourseRoadmapInfo')) {
    function getCourseRoadmapInfo(array $course, array $courseDetails, int $index): array
    {
        $id = (int)$course['id'];
        if (isset($courseDetails[$id])) {
            return $courseDetails[$id];
        }
        return [
            'badge_label' => 'Nấc thang ' . sprintf('%02d', $index + 1),
            'theme_color' => '#16538E',
            'gradient' => 'linear-gradient(135deg, #16538E 0%, #1698DC 100%)',
            'icon' => 'fa-graduation-cap',
            'subtitle' => 'Lộ trình chuẩn hóa theo tiêu chuẩn quốc tế',
            'summary' => 'Chương trình đào tạo toàn diện giúp học viên củng cố kiến thức và bứt phá điểm số.',
            'highlights' => [
                'Chương trình bám sát đề thi thực tế.',
                'Đội ngũ giảng viên nhiệt huyết, tận tâm hỗ trợ.',
                'Hệ thống bài tập bổ trợ đa dạng.',
                'Cam kết chuẩn đầu ra đúng tiến độ.'
            ],
            'phases' => [
                ['phase' => 'Chặng 1', 'title' => 'Nền tảng & Kỹ năng', 'time' => 'Tuần 1 - 2', 'icon' => 'fa-book-open', 'desc' => 'Tiếp thu kiến thức trọng tâm.'],
                ['phase' => 'Chặng 2', 'title' => 'Chiến thuật làm bài', 'time' => 'Tuần 3 - 4', 'icon' => 'fa-lightbulb', 'desc' => 'Thực hành các dạng bài thi.'],
                ['phase' => 'Chặng 3', 'title' => 'Thực hành chuyên sâu', 'time' => 'Tuần 5 - 6', 'icon' => 'fa-pen', 'desc' => 'Luyện đề và sửa lỗi 1:1.'],
                ['phase' => 'Chặng 4', 'title' => 'Tổng ôn & Đánh giá', 'time' => 'Tuần 7 - 8', 'icon' => 'fa-award', 'desc' => 'Thi thử và đánh giá kết quả.']
            ]
        ];
    }
}

// Xác định khóa học được chọn ban đầu (hỗ trợ query param ?course_id=... hoặc mặc định khóa đầu tiên)
$selectedCourseId = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$validCourseIds = array_map(fn($c) => (int)$c['id'], $roadmap);
if ($selectedCourseId <= 0 || !in_array($selectedCourseId, $validCourseIds, true)) {
    $selectedCourseId = !empty($validCourseIds) ? $validCourseIds[0] : 0;
}
?>

<div class="home-edu-container position-relative w-100 overflow-hidden">
    <!-- 1. Ambient Dynamic Glowing Orbs -->
    <div class="home-edu-orb home-edu-orb-1" aria-hidden="true"></div>
    <div class="home-edu-orb home-edu-orb-2" aria-hidden="true"></div>
    <div class="home-edu-orb home-edu-orb-3" aria-hidden="true"></div>
    <div class="home-edu-orb home-edu-orb-4" aria-hidden="true"></div>

    <!-- 2. SVG Background Grid & Geometric Waves -->
    <div class="home-edu-bg-grid" aria-hidden="true">
        <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="roadmapEduDotsPattern" x="0" y="0" width="36" height="36" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.5" fill="currentColor" opacity="0.32" />
                </pattern>
                <linearGradient id="roadmapWaveGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#16538E" stop-opacity="0.14" />
                    <stop offset="100%" stop-color="#F49819" stop-opacity="0.05" />
                </linearGradient>
            </defs>
            <rect width="100%" height="100%" fill="url(#roadmapEduDotsPattern)" />
            <!-- Soft Dynamic Curved Waves -->
            <path d="M-100,280 C300,80 600,420 1200,160 C1600,-40 1900,350 2200,240" fill="none" stroke="url(#roadmapWaveGrad1)" stroke-width="2.5" class="home-wave-line" />
            <path d="M-50,550 C350,260 750,680 1350,340 C1750,120 2050,580 2350,420" fill="none" stroke="url(#roadmapWaveGrad1)" stroke-width="1.8" stroke-dasharray="6,8" class="home-wave-line-reverse" />
        </svg>
    </div>

    <!-- 3. Floating IELTS Educational Vector Icons (Constellation) -->
    <div class="home-particle-icon h-particle-1" title="IELTS Global"><i class="fas fa-earth-americas"></i></div>
    <div class="home-particle-icon h-particle-2" title="Academic Reading"><i class="fas fa-book-open"></i></div>
    <div class="home-particle-icon h-particle-3" title="Target IELTS 8.0"><i class="fas fa-bullseye"></i></div>
    <div class="home-particle-icon h-particle-4" title="Listening Skills"><i class="fas fa-headphones-simple"></i></div>
    <div class="home-particle-icon h-particle-5" title="Writing Task"><i class="fas fa-feather-pointed"></i></div>
    <div class="home-particle-icon h-particle-6" title="Speaking Fluency"><i class="fas fa-comments"></i></div>
    <div class="home-particle-icon h-particle-7" title="Honor Medal"><i class="fas fa-medal"></i></div>
    <div class="home-particle-icon h-particle-8" title="Excellence Trophy"><i class="fas fa-trophy"></i></div>
    <div class="home-particle-icon h-particle-9" title="Academic Graduation"><i class="fas fa-graduation-cap"></i></div>
    <div class="home-particle-icon h-particle-10" title="Compass Pathway"><i class="fas fa-compass"></i></div>
    <div class="home-particle-icon h-particle-11" title="Top Band Award"><i class="fas fa-award"></i></div>
    <div class="home-particle-icon h-particle-12" title="Speed Practice"><i class="fas fa-bolt"></i></div>
    <div class="home-particle-icon h-particle-13" title="Master Crown"><i class="fas fa-crown"></i></div>
    <div class="home-particle-icon h-particle-14" title="Dictionary Vocabulary"><i class="fas fa-spell-check"></i></div>
    <div class="home-particle-icon h-particle-15" title="Microphone Pronunciation"><i class="fas fa-microphone-lines"></i></div>
    <div class="home-particle-icon h-particle-16" title="Star Achievement"><i class="fas fa-star"></i></div>

    <div class="container py-4 py-md-5 position-relative" style="z-index: 10;">

        <!-- Hero Card -->
        <div class="roadmap-hero-card p-4 p-md-5 mb-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge roadmap-pill-badge mb-3">
                        <i class="fas fa-route me-1.5"></i> HỆ THỐNG ĐÀO TẠO IELTS TINH GỌN
                    </span>
                    <h1 class="fw-bolder roadmap-hero-title mb-3">
                        Lộ Trình Học IELTS Toàn Diện <br class="d-none d-md-inline"/>
                        <span class="roadmap-gradient-text">Từ Mất Gốc Đến 7.5+ Band</span>
                    </h1>
                    <p class="roadmap-hero-desc mb-4">
                        Được thiết kế khoa học qua <strong>8 nấc thang liên hoàn</strong>, mỗi khóa học tại <?= e(APP_NAME) ?> là một lộ trình độc lập giúp học viên vững chắc nền tảng, bứt phá phản xạ và tối ưu điểm số trong thời gian ngắn nhất.
                    </p>
                    
                    <div class="d-flex flex-wrap gap-2 gap-md-3">
                        <button type="button" class="btn btn-primary-custom lumina-gradient text-white btn-custom px-4 py-2.5 fw-bold border-0 shadow-sm" onclick="document.getElementById('pathFinderSection')?.scrollIntoView({behavior: 'smooth', block: 'start'})">
                            <i class="fas fa-bullseye me-2"></i>Tìm lộ trình của tôi
                        </button>
                        <button type="button" class="btn btn-outline-primary-custom px-4 py-2.5 fw-bold" data-bs-toggle="modal" data-bs-target="#registerModal">
                            <i class="fas fa-clipboard-question me-2"></i>Kiểm tra trình độ miễn phí
                        </button>
                    </div>
                </div>

                <div class="col-lg-4 d-none d-lg-block text-center">
                    <div class="roadmap-hero-stat-card p-3 p-xl-4 mx-auto">
                        <div class="stat-badge-icon mb-3">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4 class="fw-bold mb-1 text-primary-custom">8 Nấc Thang Chuẩn</h4>
                        <p class="text-secondary small mb-3">Lộ trình cá nhân hóa cam kết đầu ra bằng văn bản</p>
                        <div class="d-flex justify-content-center gap-3 pt-2 border-top border-secondary border-opacity-10">
                            <div>
                                <div class="fw-bolder text-primary-custom fs-5">100%</div>
                                <div class="text-muted" style="font-size: 0.72rem;">Giáo viên 8.0+</div>
                            </div>
                            <div class="border-end border-secondary border-opacity-10"></div>
                            <div>
                                <div class="fw-bolder text-warning-custom fs-5">98.2%</div>
                                <div class="text-muted" style="font-size: 0.72rem;">Đạt mục tiêu</div>
                            </div>
                            <div class="border-end border-secondary border-opacity-10"></div>
                            <div>
                                <div class="fw-bolder text-success fs-5">1:1</div>
                                <div class="text-muted" style="font-size: 0.72rem;">Kèm Speaking & Writing</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Value Highlights Pills -->
            <div class="row g-2 mt-4 pt-3 border-top border-secondary border-opacity-10">
                <div class="col-6 col-md-3">
                    <div class="roadmap-mini-feature">
                        <i class="fas fa-shield-halved text-warning me-2"></i>
                        <span>Cam kết chuẩn đầu ra</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="roadmap-mini-feature">
                        <i class="fas fa-chalkboard-user text-info me-2"></i>
                        <span>Giảng viên 8.0+ IELTS</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="roadmap-mini-feature">
                        <i class="fas fa-user-pen text-primary me-2"></i>
                        <span>Chữa bài 1:1 chi tiết</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="roadmap-mini-feature">
                        <i class="fas fa-clock-rotate-left text-success me-2"></i>
                        <span>Tiết kiệm 30% thời gian</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Interactive Path Finder (Tìm Lộ Trình Theo Mục Tiêu) -->
        <div id="pathFinderSection" class="roadmap-finder-card p-4 p-md-5 mb-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <span class="badge roadmap-accent-pill mb-2">
                        <i class="fas fa-calculator me-1"></i> CÔNG CỤ TÍNH LỘ TRÌNH
                    </span>
                    <h2 class="fw-bold mb-2 fs-3 text-primary-custom">Bạn Đang Ở Mức Nào & Muốn Đạt Mấy Chấm?</h2>
                    <p class="text-secondary small mb-4">
                        Chọn trình độ hiện tại và mục tiêu mong muốn. Hệ thống sẽ tự động đề xuất chuỗi khóa học phù hợp nhất kèm thời gian dự kiến.
                    </p>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-bold text-muted" for="finderCurrentScore">Trình độ hiện tại của bạn:</label>
                            <select id="finderCurrentScore" class="form-select finder-select">
                                <option value="0" selected>Mất gốc / Chưa biết gì (0.0)</option>
                                <option value="1.5">Mới bắt đầu (1.5)</option>
                                <option value="3.0">Sơ cấp (3.0)</option>
                                <option value="3.5">Tiền trung cấp (3.5)</option>
                                <option value="4.5">Trung cấp (4.5)</option>
                                <option value="5.5">Khá (5.5)</option>
                                <option value="6.5">Trên khá (6.5)</option>
                                <option value="7.0">Nâng cao (7.0)</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-bold text-muted" for="finderTargetScore">Mục tiêu bạn muốn đạt:</label>
                            <select id="finderTargetScore" class="form-select finder-select">
                                <option value="3.0">IELTS 3.0</option>
                                <option value="3.5">IELTS 3.5</option>
                                <option value="4.5">IELTS 4.5</option>
                                <option value="5.5">IELTS 5.5</option>
                                <option value="6.5" selected>IELTS 6.5 (Mục tiêu phổ biến)</option>
                                <option value="7.0">IELTS 7.0</option>
                                <option value="7.5">IELTS 7.5+</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="finder-result-box p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary border-opacity-10">
                            <span class="text-muted small fw-bold text-uppercase">
                                <i class="fas fa-sparkles text-warning me-1.5"></i> Lộ trình được gợi ý cho bạn
                            </span>
                            <span id="finderSummaryBadge" class="badge bg-primary-custom px-3 py-1.5 rounded-pill">
                                6 Khóa liên hoàn
                            </span>
                        </div>

                        <div class="row g-3 mb-3 text-center">
                            <div class="col-4">
                                <div class="finder-stat-item">
                                    <div class="stat-number text-primary-custom" id="finderTotalCourses">6</div>
                                    <div class="stat-label">Khóa học</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="finder-stat-item">
                                    <div class="stat-number text-warning-custom" id="finderTotalSessions">149</div>
                                    <div class="stat-label">Tổng số buổi</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="finder-stat-item">
                                    <div class="stat-number text-success" id="finderEstTime">~ 12-14</div>
                                    <div class="stat-label">Tháng ước tính</div>
                                </div>
                            </div>
                        </div>

                        <!-- Pathway pills flow -->
                        <div class="finder-flow-container mb-3" id="finderCourseFlow">
                            <!-- Dynamic JS fills this -->
                        </div>

                        <div class="d-flex flex-wrap gap-2 pt-2 justify-content-end align-items-center">
                            <button type="button" class="btn btn-sm btn-finder-action btn-finder-outline px-3.5 py-2 fw-semibold" id="btnFocusFirstCourse">
                                <i class="fas fa-arrow-down me-1.5"></i> Xem chi tiết khóa bắt đầu
                            </button>
                            <button type="button" 
                                    class="btn btn-sm btn-finder-action btn-finder-primary text-white px-3.5 py-2 fw-bold" 
                                    id="btnRegisterSuggested"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#registerModal">
                                <i class="fas fa-paper-plane me-1.5"></i> Nhận tư vấn toàn bộ lộ trình này
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Interactive Course Stepper & Deep Dive Showcase -->
        <div id="courseStepperSection" class="mb-5">
            <div class="text-center mb-4">
                <span class="badge roadmap-pill-badge mb-2">DANH MỤC 8 KHÓA HỌC</span>
                <h2 class="fw-bolder text-primary-custom fs-2 mb-2">Chọn Khóa Học Để Xem Chi Tiết Lộ Trình</h2>
                <p class="text-secondary small mx-auto" style="max-width: 600px;">
                    Mỗi khóa học được thiết kế độc lập thành 4 chặng chuyên biệt. Nhấn vào từng khóa học bên dưới để khám phá nội dung đào tạo và cam kết đầu ra.
                </p>
            </div>

            <!-- Horizontal Stepper / Tabs -->
            <div class="roadmap-stepper-scroll mb-4">
                <div class="roadmap-stepper-nav" id="courseStepperNav" role="tablist">
                    <?php foreach ($roadmap as $index => $c): 
                        $cid = (int)$c['id'];
                        $info = getCourseRoadmapInfo($c, $courseDetails, $index);
                        $rawEntry = !empty($c['entry_score']) ? $c['entry_score'] : '0.0';
                        $rawTarget = !empty($c['target_score']) ? $c['target_score'] : '7.5+';
                        $numEntry = is_numeric($rawEntry) ? (float)$rawEntry : 0.0;
                        $numTarget = (float)$rawTarget;
                        $badgeEntry = ($numEntry <= 0) ? '0.0' : $rawEntry;
                        $isActive = ($cid === $selectedCourseId);
                    ?>
                    <button type="button" 
                            class="stepper-tab-btn <?= $isActive ? 'active' : '' ?>" 
                            data-course-id="<?= $cid ?>"
                            data-course-index="<?= $index ?>"
                            data-entry="<?= $numEntry ?>"
                            data-target="<?= $numTarget ?>"
                            data-duration="<?= (int)$c['duration'] ?>"
                            id="tab-btn-<?= $cid ?>"
                            role="tab"
                            aria-selected="<?= $isActive ? 'true' : 'false' ?>">
                        <div class="stepper-tab-header align-items-center gap-2">
                            <img src="<?= course_image($c['thumbnail'] ?? null) ?>" 
                                 alt="" 
                                 class="rounded-2 object-fit-cover flex-shrink-0" 
                                 style="width: 28px; height: 28px; border: 1px solid rgba(0,0,0,0.08);"
                                 onerror="this.onerror=null;this.src='<?= default_course_image() ?>';">
                            <span class="stepper-step-number"><?= e($info['badge_label']) ?></span>
                            <i class="fas <?= $info['icon'] ?> stepper-step-icon ms-auto" style="color: <?= $info['theme_color'] ?>;"></i>
                        </div>
                        <div class="stepper-tab-title text-truncate"><?= e($c['name']) ?></div>
                        <div class="stepper-tab-score">
                            <i class="fas fa-arrow-trend-up me-1"></i><?= e($badgeEntry) ?> &rarr; <?= e($rawTarget) ?> Band
                        </div>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Active Course Detailed Showcase Container -->
            <div class="roadmap-showcase-container" id="roadmapShowcaseWrapper">
                <?php foreach ($roadmap as $index => $c): 
                    $cid = (int)$c['id'];
                    $info = getCourseRoadmapInfo($c, $courseDetails, $index);
                    $rawEntry = !empty($c['entry_score']) ? $c['entry_score'] : '0.0';
                    $rawTarget = !empty($c['target_score']) ? $c['target_score'] : '7.5+';
                    $numEntry = is_numeric($rawEntry) ? (float)$rawEntry : 0.0;
                    $entryDisplay = ($numEntry <= 0 || mb_strtolower($rawEntry) === 'mất gốc') ? 'Mất gốc (0.0)' : $rawEntry . ' Band';
                    $targetDisplay = $rawTarget . ' Band';
                    $isActive = ($cid === $selectedCourseId);
                ?>
                <div class="course-showcase-panel <?= $isActive ? 'active' : '' ?>" 
                     id="course-panel-<?= $cid ?>" 
                     data-course-id="<?= $cid ?>"
                     role="tabpanel">
                    <div class="row g-4">
                        <!-- Left Column: Course Overview & Highlights -->
                        <div class="col-lg-5">
                            <div class="course-meta-box p-4 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <!-- Banner ảnh khóa học -->
                                    <div class="course-showcase-thumb-wrap mb-3 overflow-hidden rounded-4 shadow-sm position-relative" style="height: 190px; background: #e8eef8;">
                                        <img src="<?= course_image($c['thumbnail'] ?? null) ?>" 
                                             alt="<?= e($c['name']) ?>" 
                                             class="w-100 h-100 object-fit-cover" 
                                             onerror="this.onerror=null;this.src='<?= default_course_image() ?>';">
                                        <div class="position-absolute top-0 start-0 m-2.5">
                                            <span class="badge course-tier-badge shadow" style="background: <?= $info['gradient'] ?>; color: #fff;">
                                                <i class="fas <?= $info['icon'] ?> me-1"></i> <?= e($info['badge_label']) ?>
                                            </span>
                                        </div>
                                        <div class="position-absolute bottom-0 end-0 m-2.5">
                                            <span class="course-band-pill shadow-sm" style="background: rgba(0,0,0,0.68); color: #fff; backdrop-filter: blur(4px);">
                                                Mục tiêu: <strong><?= e($rawTarget) ?> IELTS</strong>
                                            </span>
                                        </div>
                                    </div>

                                    <h3 class="fw-bolder text-primary-custom mb-1 fs-3">
                                        <?= e($c['name']) ?>
                                    </h3>
                                    <p class="course-subtitle-text mb-3">
                                        <?= e($info['subtitle']) ?>
                                    </p>

                                    <!-- Dynamic Description (ưu tiên mô tả từ DB nếu được admin cập nhật) -->
                                    <?php
                                    $cleanDbDesc = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($c['description'] ?? ''))));
                                    $displayDesc = (!empty($cleanDbDesc) && mb_strlen($cleanDbDesc) > 25 && !str_starts_with($cleanDbDesc, 'Giới thiệu khóa học')) 
                                        ? $cleanDbDesc 
                                        : ($info['summary'] ?? 'Khóa học được thiết kế khoa học giúp học viên củng cố kiến thức và bứt phá điểm số chuẩn quốc tế.');
                                    ?>
                                    <p class="course-clean-desc mb-4">
                                        <?= e($displayDesc) ?>
                                    </p>

                                    <!-- Key Metrics Grid -->
                                    <div class="course-metrics-grid mb-4">
                                        <div class="metric-item">
                                            <div class="metric-icon"><i class="fas fa-stopwatch"></i></div>
                                            <div class="metric-content">
                                                <span class="label">Thời lượng</span>
                                                <span class="val"><?= (int)$c['duration'] ?> buổi học</span>
                                            </div>
                                        </div>
                                        <div class="metric-item">
                                            <div class="metric-icon"><i class="fas fa-user-graduate"></i></div>
                                            <div class="metric-content">
                                                <span class="label">Đầu vào</span>
                                                <span class="val"><?= e($entryDisplay) ?></span>
                                            </div>
                                        </div>
                                        <div class="metric-item">
                                            <div class="metric-icon"><i class="fas fa-bullseye"></i></div>
                                            <div class="metric-content">
                                                <span class="label">Cam kết đầu ra</span>
                                                <span class="val text-success fw-bold"><?= e($targetDisplay) ?></span>
                                            </div>
                                        </div>
                                        <div class="metric-item">
                                            <div class="metric-icon"><i class="fas fa-tag"></i></div>
                                            <div class="metric-content">
                                                <span class="label">Học phí</span>
                                                <span class="val text-primary-custom fw-bold"><?= formatCurrency((float)$c['price']) ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Value Highlights -->
                                    <h6 class="fw-bold small text-uppercase text-muted mb-2.5">
                                        <i class="fas fa-circle-check text-success me-1"></i> Giá trị đặc quyền của khóa
                                    </h6>
                                    <ul class="course-highlights-list list-unstyled mb-4">
                                        <?php foreach ($info['highlights'] as $hl): ?>
                                        <li>
                                            <i class="fas fa-check text-primary-custom me-2"></i>
                                            <span><?= e($hl) ?></span>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex flex-wrap gap-2 pt-3 border-top border-secondary border-opacity-10">
                                    <button type="button" 
                                            class="btn btn-primary-custom lumina-gradient text-white flex-grow-1 py-2.5 fw-bold border-0 btn-register-course"
                                            data-course-id="<?= $cid ?>"
                                            data-course-name="<?= e($c['name']) ?>"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#registerModal">
                                        <i class="fas fa-pen-nib me-1.5"></i> Đăng ký khóa này
                                    </button>
                                    <a href="<?= url('courses/' . $cid) ?>" class="btn btn-outline-primary-custom py-2.5 px-3 fw-bold">
                                        <i class="fas fa-arrow-up-right-from-square me-1"></i> Chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Internal 4-Stage Course Roadmap -->
                        <div class="col-lg-7">
                            <div class="course-phases-box p-4 h-100">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary border-opacity-10">
                                    <h5 class="fw-bold text-primary-custom mb-0">
                                        <i class="fas fa-stairs me-2" style="color: <?= $info['theme_color'] ?>;"></i>
                                        Lộ Trình Đào Tạo 4 Chặng Trong Khóa
                                    </h5>
                                    <span class="roadmap-phase-count-badge">
                                        Phân bổ: <?= (int)$c['duration'] ?> buổi
                                    </span>
                                </div>

                                <!-- Phase Timeline -->
                                <div class="course-phase-timeline">
                                    <?php foreach ($info['phases'] as $pIdx => $phase): ?>
                                    <div class="phase-timeline-node">
                                        <div class="phase-node-marker" style="background: <?= $info['gradient'] ?>;">
                                            <i class="fas <?= $phase['icon'] ?>"></i>
                                        </div>
                                        <div class="phase-node-content">
                                            <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-1">
                                                <div>
                                                    <span class="phase-badge me-2" style="color: <?= $info['theme_color'] ?>;">
                                                        <?= e($phase['phase']) ?>
                                                    </span>
                                                    <strong class="phase-node-title"><?= e($phase['title']) ?></strong>
                                                </div>
                                                <span class="phase-time-tag">
                                                    <i class="far fa-clock me-1"></i><?= e($phase['time']) ?>
                                                </span>
                                            </div>
                                            <p class="phase-node-desc mb-0">
                                                <?= e($phase['desc']) ?>
                                            </p>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Assessment & Policy Footnote -->
                                <div class="phase-note-card mt-4 p-3 d-flex align-items-center gap-3">
                                    <div class="note-icon text-primary-custom fs-4">
                                        <i class="fas fa-handshake-angle"></i>
                                    </div>
                                    <div class="note-text small text-secondary">
                                        <strong>Cam kết đồng hành:</strong> Học viên được kiểm tra tiến độ định kỳ qua từng chặng. Trường hợp chưa đạt chuẩn đầu ra <?= e($rawTarget) ?> band, trung tâm hỗ trợ <em>học lại miễn phí 100%</em> cho đến khi đạt mục tiêu.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Section: Full Roadmap Overview Matrix (8 Cards Grid) -->
        <div class="roadmap-matrix-section mb-5">
            <div class="text-center mb-4">
                <span class="badge roadmap-pill-badge mb-2">TỔNG QUAN HỆ THỐNG</span>
                <h2 class="fw-bolder text-primary-custom fs-3 mb-2">Bảng Tổng Quan 8 Cấp Độ Đào Tạo</h2>
                <p class="text-secondary small mx-auto" style="max-width: 620px;">
                    Tổng thể con đường chinh phục IELTS từ số 0 đến bậc thầy 7.5+. Nhấn vào khóa học bất kỳ để xem chi tiết lộ trình học.
                </p>
            </div>

            <div class="row g-3">
                <?php foreach ($roadmap as $index => $c): 
                    $cid = (int)$c['id'];
                    $info = getCourseRoadmapInfo($c, $courseDetails, $index);
                    $rawEntry = !empty($c['entry_score']) ? $c['entry_score'] : '0.0';
                    $rawTarget = !empty($c['target_score']) ? $c['target_score'] : '7.5+';
                    $numEntry = is_numeric($rawEntry) ? (float)$rawEntry : 0.0;
                    $badgeEntry = ($numEntry <= 0) ? '0.0' : $rawEntry;
                ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="matrix-card p-3 h-100 d-flex flex-column justify-content-between" data-target-course="<?= $cid ?>">
                        <div>
                            <!-- Ảnh khóa học trong ma trận -->
                            <div class="matrix-thumb-box mb-2.5 overflow-hidden rounded-3 position-relative" style="height: 115px; background: #e8eef8;">
                                <img src="<?= course_image($c['thumbnail'] ?? null) ?>" 
                                     alt="<?= e($c['name']) ?>" 
                                     class="w-100 h-100 object-fit-cover" 
                                     onerror="this.onerror=null;this.src='<?= default_course_image() ?>';">
                                <span class="matrix-level-tag position-absolute top-0 start-0 m-2 shadow-sm" style="background: <?= $info['gradient'] ?>; color: #fff;">
                                    <?= e($info['badge_label']) ?>
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-primary-custom mb-0 text-truncate" title="<?= e($c['name']) ?>" style="font-size: 0.95rem;">
                                    <?= e($c['name']) ?>
                                </h6>
                                <span class="matrix-score-pill flex-shrink-0 ms-1">
                                    <?= e($badgeEntry) ?> &rarr; <?= e($rawTarget) ?>
                                </span>
                            </div>
                            <p class="matrix-desc small mb-3">
                                <?= e(truncate($info['summary'] ?? '', 85)) ?>
                            </p>
                        </div>
                        <div class="pt-2 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">
                                <i class="fas fa-clock me-1"></i><?= (int)$c['duration'] ?> buổi
                            </span>
                            <button type="button" class="btn btn-sm btn-link text-decoration-none fw-bold p-0 text-primary-custom btn-matrix-switch" data-course-id="<?= $cid ?>">
                                Xem lộ trình &rarr;
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Section: Bottom CTA Banner -->
        <div class="roadmap-bottom-cta p-4 p-md-5 text-center text-white mb-4">
            <div class="mx-auto" style="max-width: 680px;">
                <span class="badge bg-white text-primary-custom fw-bold px-3 py-1.5 rounded-pill mb-3">
                    <i class="fas fa-gift text-warning me-1"></i> ĐẶC QUYỀN HÔM NAY
                </span>
                <h2 class="fw-bolder mb-3 fs-2 text-white">Bạn Chưa Rõ Trình Độ Hiện Tại Của Mình?</h2>
                <p class="text-white-50 mb-4 fs-6">
                    Đăng ký làm bài Test IELTS 4 kỹ năng chuẩn Cambridge hoàn toàn miễn phí. Đội ngũ giáo viên 8.0+ sẽ trực tiếp chấm chữa và tư vấn lộ trình học tối ưu riêng cho bạn.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <button type="button" class="btn btn-cta-highlight px-5 py-3 fw-bolder rounded-pill shadow" data-bs-toggle="modal" data-bs-target="#registerModal">
                        <i class="fas fa-pen-to-square me-2 text-warning"></i> Đăng Ký Test Trình Độ & Nhận Lộ Trình
                    </button>
                    <a href="tel:0987654321" class="btn btn-outline-light px-4 py-3 fw-bold rounded-pill">
                        <i class="fas fa-phone-volume me-2"></i> Hotline Tư Vấn
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Roadmap Page Scope Styling */
:root {
    --rm-primary: #16538E;
    --rm-accent: #F49819;
    --rm-card-bg: rgba(255, 255, 255, 0.95);
    --rm-card-border: rgba(22, 83, 142, 0.12);
    --rm-text-main: #0d1c38;
    --rm-text-sub: #4b5563;
    --rm-text-muted: #6b7280;
    --rm-shadow: 0 8px 24px rgba(22, 83, 142, 0.08);
    --rm-shadow-hover: 0 14px 32px rgba(22, 83, 142, 0.14);
    --rm-pill-bg: rgba(22, 83, 142, 0.08);
    --rm-subtle-box: #f8fafc;
}

[data-theme="dark"] {
    --rm-primary: #38bdf8;
    --rm-accent: #fbbf24;
    --rm-card-bg: rgba(18, 24, 38, 0.95);
    --rm-card-border: rgba(255, 255, 255, 0.1);
    --rm-text-main: #f1f5f9;
    --rm-text-sub: #cbd5e1;
    --rm-text-muted: #94a3b8;
    --rm-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
    --rm-shadow-hover: 0 14px 32px rgba(0, 0, 0, 0.6);
    --rm-pill-bg: rgba(244, 152, 25, 0.15);
    --rm-subtle-box: #0f1422;
}

.roadmap-page-wrapper {
    width: 100%;
    overflow-x: hidden;
}

/* Dynamic Educational Background (đồng bộ với Trang chủ & Login) */
.home-edu-container {
    background: radial-gradient(circle at 12% 15%, rgba(22, 152, 220, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 88% 30%, rgba(244, 152, 25, 0.13) 0%, transparent 40%),
                radial-gradient(circle at 18% 70%, rgba(22, 83, 142, 0.1) 0%, transparent 45%),
                radial-gradient(circle at 82% 85%, rgba(244, 152, 25, 0.12) 0%, transparent 40%),
                linear-gradient(135deg, #F0F6FC 0%, #E2EFFE 50%, #EDF5FF 100%) !important;
    position: relative;
    overflow: hidden;
    min-height: 100vh;
}

/* 1. Dynamic Glowing Orbs */
.home-edu-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
    will-change: transform;
    transform: translateZ(0);
}
.home-edu-orb-1 {
    width: 480px;
    height: 480px;
    top: -100px;
    left: -80px;
    background: radial-gradient(circle, rgba(22, 152, 220, 0.28) 0%, rgba(22, 152, 220, 0) 70%);
    filter: blur(52px);
    animation: hFloatOrb1 16s ease-in-out infinite alternate;
}
.home-edu-orb-2 {
    width: 440px;
    height: 440px;
    top: 25%;
    right: -60px;
    background: radial-gradient(circle, rgba(244, 152, 25, 0.25) 0%, rgba(244, 152, 25, 0) 70%);
    filter: blur(50px);
    animation: hFloatOrb2 20s ease-in-out infinite alternate;
}
.home-edu-orb-3 {
    width: 420px;
    height: 420px;
    top: 60%;
    left: -60px;
    background: radial-gradient(circle, rgba(22, 83, 142, 0.22) 0%, rgba(22, 83, 142, 0) 70%);
    filter: blur(48px);
    animation: hFloatOrb3 18s ease-in-out infinite alternate;
}
.home-edu-orb-4 {
    width: 440px;
    height: 440px;
    bottom: -60px;
    right: 6%;
    background: radial-gradient(circle, rgba(244, 152, 25, 0.24) 0%, rgba(244, 152, 25, 0) 70%);
    filter: blur(52px);
    animation: hFloatOrb1 22s ease-in-out 2s infinite alternate;
}

@keyframes hFloatOrb1 {
    0%   { transform: translate3d(0, 0, 0) scale(1); }
    50%  { transform: translate3d(35px, 40px, 0) scale(1.08); }
    100% { transform: translate3d(-25px, 50px, 0) scale(0.96); }
}
@keyframes hFloatOrb2 {
    0%   { transform: translate3d(0, 0, 0) scale(1); }
    50%  { transform: translate3d(-40px, -35px, 0) scale(1.1); }
    100% { transform: translate3d(25px, -45px, 0) scale(0.94); }
}
@keyframes hFloatOrb3 {
    0%   { transform: translate3d(0, 0, 0) scale(0.96); }
    100% { transform: translate3d(45px, -25px, 0) scale(1.12); }
}

/* 2. Grid and Curved Waves */
.home-edu-bg-grid {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 2;
    color: #16538E;
    transform: translateZ(0);
}
.home-wave-line {
    animation: hWaveDrift 20s ease-in-out infinite alternate;
    will-change: transform;
}
.home-wave-line-reverse {
    animation: hWaveDriftRev 24s ease-in-out infinite alternate;
    will-change: transform;
}
@keyframes hWaveDrift {
    0%   { transform: translate3d(-40px, 0, 0); }
    100% { transform: translate3d(60px, 25px, 0); }
}
@keyframes hWaveDriftRev {
    0%   { transform: translate3d(50px, 0, 0); }
    100% { transform: translate3d(-50px, -20px, 0); }
}

/* 3. Floating IELTS Particles */
.home-particle-icon {
    position: absolute;
    color: #16538E;
    opacity: 0.32;
    pointer-events: none;
    z-index: 3;
    transition: opacity 0.25s ease;
    filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.1));
    transform: translateZ(0);
    will-change: transform;
    backface-visibility: hidden;
}

.h-particle-1  { top: 4%; left: 3%; font-size: 2.3rem; color: #38bdf8; animation: hpFloat1 9s ease-in-out infinite alternate; }
.h-particle-2  { top: 12%; right: 4%; font-size: 2.1rem; color: #fbbf24; animation: hpFloat2 11s ease-in-out 1s infinite alternate; }
.h-particle-3  { top: 22%; left: 2%; font-size: 2.0rem; color: #818cf8; animation: hpFloat3 8.5s ease-in-out 0.5s infinite alternate; }
.h-particle-4  { top: 32%; right: 3%; font-size: 2.2rem; color: #f97316; animation: hpFloat1 10s ease-in-out 2s infinite alternate; }
.h-particle-5  { top: 44%; left: 3%; font-size: 2.1rem; color: #14b8a6; animation: hpFloat2 12s ease-in-out 1.5s infinite alternate; }
.h-particle-6  { top: 54%; right: 2%; font-size: 2.0rem; color: #3b82f6; animation: hpFloat3 9.5s ease-in-out infinite alternate; }
.h-particle-7  { top: 64%; left: 2%; font-size: 2.2rem; color: #eab308; animation: hpFloat1 13s ease-in-out 2.5s infinite alternate; }
.h-particle-8  { top: 74%; right: 3%; font-size: 2.4rem; color: #0ea5e9; animation: hpFloat2 10.5s ease-in-out 0.8s infinite alternate; }
.h-particle-9  { top: 84%; left: 4%; font-size: 2.0rem; color: #a855f7; animation: hpFloat3 12.5s ease-in-out 1.2s infinite alternate; }
.h-particle-10 { top: 92%; right: 4%; font-size: 2.3rem; color: #f59e0b; animation: hpFloat1 11.5s ease-in-out 1.8s infinite alternate; }
.h-particle-11 { top: 18%; left: 95%; font-size: 1.8rem; color: #10b981; animation: hpFloat2 9s ease-in-out 0.4s infinite alternate; }
.h-particle-12 { top: 38%; left: 4%; font-size: 1.9rem; color: #3b82f6; animation: hpFloat1 11.5s ease-in-out 1.6s infinite alternate; }
.h-particle-13 { top: 48%; right: 5%; font-size: 2.1rem; color: #f59e0b; animation: hpFloat3 8.5s ease-in-out 0.7s infinite alternate; }
.h-particle-14 { top: 68%; right: 4%; font-size: 2.2rem; color: #06b6d4; animation: hpFloat1 10s ease-in-out 2.2s infinite alternate; }
.h-particle-15 { top: 78%; left: 3%; font-size: 2.0rem; color: #8b5cf6; animation: hpFloat2 12s ease-in-out 1.3s infinite alternate; }
.h-particle-16 { top: 96%; left: 6%; font-size: 2.1rem; color: #ea580c; animation: hpFloat1 13s ease-in-out 2s infinite alternate; }

@keyframes hpFloat1 {
    0%   { transform: translate3d(0, 0, 0) rotate(0deg) scale(1); }
    50%  { transform: translate3d(0, -16px, 0) rotate(10deg) scale(1.08); }
    100% { transform: translate3d(0, 10px, 0) rotate(-8deg) scale(0.95); }
}
@keyframes hpFloat2 {
    0%   { transform: translate3d(0, 0, 0) rotate(0deg) scale(1); }
    50%  { transform: translate3d(0, 14px, 0) rotate(-12deg) scale(0.94); }
    100% { transform: translate3d(0, -10px, 0) rotate(6deg) scale(1.06); }
}
@keyframes hpFloat3 {
    0%   { transform: translate3d(0, 0, 0) rotate(0deg) scale(0.96); }
    50%  { transform: translate3d(0, -18px, 0) rotate(8deg) scale(1.08); }
    100% { transform: translate3d(0, 6px, 0) rotate(-5deg) scale(1); }
}

/* Dark mode for Edu Background */
[data-theme="dark"] .home-edu-container {
    background: radial-gradient(circle at 10% 12%, rgba(22, 152, 220, 0.16) 0%, transparent 40%),
                radial-gradient(circle at 90% 35%, rgba(244, 152, 25, 0.16) 0%, transparent 40%),
                radial-gradient(circle at 15% 65%, rgba(13, 27, 52, 0.8) 0%, transparent 45%),
                radial-gradient(circle at 85% 88%, rgba(244, 152, 25, 0.14) 0%, transparent 40%),
                #060c18 !important;
    border-color: rgba(255, 255, 255, 0.08);
}
[data-theme="dark"] .home-edu-bg-grid {
    color: #94a3b8;
}
[data-theme="dark"] .home-particle-icon {
    opacity: 0.5;
    filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.4));
}

#courseStepperSection,
#pathFinderSection {
    scroll-margin-top: 90px;
}

/* Hero Card */
.roadmap-hero-card {
    background: var(--rm-card-bg);
    border: 1px solid var(--rm-card-border);
    border-radius: 24px;
    box-shadow: var(--rm-shadow);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
}

.roadmap-pill-badge {
    background: var(--rm-pill-bg);
    color: var(--rm-primary);
    font-weight: 700;
    font-size: 0.78rem;
    letter-spacing: 0.5px;
    padding: 7px 16px;
    border-radius: 50px;
    display: inline-block;
}

[data-theme="dark"] .roadmap-pill-badge {
    color: var(--rm-accent);
}

.roadmap-hero-title {
    color: var(--rm-text-main);
    font-size: clamp(1.8rem, 4vw, 2.7rem);
    letter-spacing: -0.5px;
    line-height: 1.25;
}

.roadmap-hero-desc {
    color: var(--rm-text-sub);
    font-size: 1rem;
    max-width: 680px;
    line-height: 1.7;
}

.roadmap-gradient-text {
    background: linear-gradient(135deg, #16538E 0%, #F49819 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

[data-theme="dark"] .roadmap-gradient-text {
    background: linear-gradient(135deg, #38bdf8 0%, #fbbf24 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.roadmap-hero-stat-card {
    background: var(--rm-subtle-box);
    border: 1px solid var(--rm-card-border);
    border-radius: 20px;
    box-shadow: var(--rm-shadow);
}

.stat-badge-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #16538E 0%, #F49819 100%);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    box-shadow: 0 6px 16px rgba(244, 152, 25, 0.3);
}

.roadmap-mini-feature {
    display: flex;
    align-items: center;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--rm-text-main);
}

/* Path Finder Calculator Card */
.roadmap-finder-card {
    background: var(--rm-card-bg);
    border: 1px solid var(--rm-card-border);
    border-radius: 24px;
    box-shadow: var(--rm-shadow);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
}

.roadmap-accent-pill {
    background: rgba(244, 152, 25, 0.12);
    color: #F49819;
    font-weight: 700;
    font-size: 0.75rem;
    padding: 6px 14px;
    border-radius: 50px;
}

.finder-select {
    border-radius: 12px;
    border: 1.5px solid var(--rm-card-border);
    background-color: var(--rm-subtle-box);
    color: var(--rm-text-main);
    font-size: 0.9rem;
    font-weight: 600;
    padding: 10px 14px;
}

.finder-select:focus {
    border-color: var(--rm-primary);
    box-shadow: 0 0 0 3px rgba(22, 83, 142, 0.15);
}

.finder-result-box {
    background: var(--rm-subtle-box);
    border: 1px dashed var(--rm-card-border);
    border-radius: 18px;
}

.finder-stat-item {
    padding: 8px;
    border-radius: 12px;
    background: var(--rm-card-bg);
    border: 1px solid var(--rm-card-border);
}

.finder-stat-item .stat-number {
    font-size: 1.35rem;
    font-weight: 800;
    line-height: 1.2;
}

.finder-stat-item .stat-label {
    font-size: 0.72rem;
    color: var(--rm-text-muted);
    font-weight: 600;
    text-transform: uppercase;
}

.finder-flow-container {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    padding: 12px 14px;
    background: var(--rm-card-bg);
    border-radius: 12px;
    border: 1px solid var(--rm-card-border);
    min-height: 52px;
}

.finder-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 50px;
    background: rgba(22, 83, 142, 0.08);
    color: var(--rm-primary);
    border: 1px solid rgba(22, 83, 142, 0.15);
    cursor: pointer;
    transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
}

.finder-chip:hover {
    transform: translateY(-2px);
    background: #16538E;
    color: #fff;
}

[data-theme="dark"] .finder-chip {
    background: rgba(56, 189, 248, 0.12);
    color: #38bdf8;
    border-color: rgba(56, 189, 248, 0.25);
}

[data-theme="dark"] .finder-chip:hover {
    background: #38bdf8;
    color: #0c1629;
}

.finder-arrow {
    color: var(--rm-text-muted);
    font-size: 0.75rem;
}

/* Stepper Horizontal Navigation Bar */
.roadmap-stepper-scroll {
    overflow-x: auto;
    padding-bottom: 12px;
    -webkit-overflow-scrolling: touch;
}

.roadmap-stepper-scroll::-webkit-scrollbar {
    height: 6px;
}
.roadmap-stepper-scroll::-webkit-scrollbar-thumb {
    background: var(--rm-card-border);
    border-radius: 4px;
}

.roadmap-stepper-nav {
    display: flex;
    gap: 12px;
    min-width: 1060px;
    padding: 4px;
}

.stepper-tab-btn {
    flex: 1;
    min-width: 125px;
    background: var(--rm-card-bg);
    border: 1.5px solid var(--rm-card-border);
    border-bottom: 3.5px solid transparent;
    border-radius: 16px;
    padding: 12px 14px;
    text-align: left;
    cursor: pointer;
    transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    position: relative;
}

.stepper-tab-btn:hover {
    transform: translateY(-2px);
    border-color: var(--rm-primary);
    box-shadow: var(--rm-shadow);
}

.stepper-tab-btn.active {
    border-color: #F49819;
    border-bottom: 3.5px solid #F49819;
    background: var(--rm-card-bg);
    box-shadow: 0 8px 24px rgba(244, 152, 25, 0.2);
    transform: translateY(-2px);
}

.stepper-tab-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 6px;
}

.stepper-step-number {
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--rm-text-muted);
    text-transform: uppercase;
}

.stepper-tab-btn.active .stepper-step-number {
    color: #F49819;
}

.stepper-step-icon {
    font-size: 0.9rem;
}

.stepper-tab-title {
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--rm-text-main);
    margin-bottom: 4px;
}

.stepper-tab-score {
    font-size: 0.74rem;
    font-weight: 700;
    color: var(--rm-primary);
}

/* Course Showcase Panels */
.roadmap-showcase-container {
    position: relative;
}

.course-showcase-panel {
    display: none;
    opacity: 0;
    transition: opacity 0.25s ease;
}

.course-showcase-panel.active {
    display: block;
    opacity: 1;
}

.course-meta-box,
.course-phases-box {
    background: var(--rm-card-bg);
    border: 1px solid var(--rm-card-border);
    border-radius: 24px;
    box-shadow: var(--rm-shadow);
}

.course-tier-badge {
    font-weight: 700;
    font-size: 0.78rem;
    padding: 6px 14px;
    border-radius: 50px;
}

.course-band-pill {
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--rm-primary);
    background: var(--rm-pill-bg);
    padding: 6px 14px;
    border-radius: 50px;
}

.course-subtitle-text {
    font-size: 0.92rem;
    font-weight: 600;
    color: var(--rm-accent);
}

.course-clean-desc {
    color: var(--rm-text-sub);
    font-size: 0.88rem;
    line-height: 1.6;
}

.course-metrics-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

.metric-item {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--rm-subtle-box);
    border: 1px solid var(--rm-card-border);
    border-radius: 12px;
    padding: 10px 12px;
}

.metric-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: rgba(22, 83, 142, 0.08);
    color: var(--rm-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    flex-shrink: 0;
}

[data-theme="dark"] .metric-icon {
    background: rgba(56, 189, 248, 0.12);
    color: #38bdf8;
}

.metric-content .label {
    display: block;
    font-size: 0.7rem;
    color: var(--rm-text-muted);
    font-weight: 600;
}

.metric-content .val {
    display: block;
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--rm-text-main);
}

.course-highlights-list li {
    font-size: 0.86rem;
    color: var(--rm-text-sub);
    margin-bottom: 8px;
    line-height: 1.5;
}

/* Phase Timeline (Right Column) */
.roadmap-phase-count-badge {
    font-size: 0.75rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 50px;
    background: var(--rm-subtle-box);
    color: var(--rm-text-sub);
    border: 1px solid var(--rm-card-border);
}

.course-phase-timeline {
    position: relative;
    padding-left: 44px;
}

.course-phase-timeline::before {
    content: '';
    position: absolute;
    left: 19px;
    top: 15px;
    bottom: 20px;
    width: 2.5px;
    background: linear-gradient(180deg, var(--rm-primary) 0%, #F49819 100%);
    border-radius: 4px;
}

.phase-timeline-node {
    position: relative;
    margin-bottom: 18px;
}

.phase-timeline-node:last-child {
    margin-bottom: 0;
}

.phase-node-marker {
    position: absolute;
    left: -44px;
    top: 0;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 0.85rem;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    z-index: 1;
}

.phase-node-content {
    background: var(--rm-subtle-box);
    border: 1px solid var(--rm-card-border);
    border-radius: 16px;
    padding: 14px 16px;
    margin-left: 8px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.phase-node-content:hover {
    transform: translateX(4px);
    box-shadow: var(--rm-shadow);
}

.phase-badge {
    font-size: 0.72rem;
    font-weight: 800;
    padding: 3px 8px;
    border-radius: 6px;
    background: rgba(22, 83, 142, 0.08);
}

[data-theme="dark"] .phase-badge {
    background: rgba(255, 255, 255, 0.08);
}

.phase-node-title {
    font-size: 0.92rem;
    color: var(--rm-text-main);
}

.phase-time-tag {
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--rm-text-muted);
    background: var(--rm-card-bg);
    padding: 2px 8px;
    border-radius: 50px;
    border: 1px solid var(--rm-card-border);
}

.phase-node-desc {
    font-size: 0.82rem;
    color: var(--rm-text-muted);
    line-height: 1.6;
}

.phase-note-card {
    background: rgba(22, 83, 142, 0.05);
    border: 1px solid rgba(22, 83, 142, 0.12);
    border-radius: 14px;
}

[data-theme="dark"] .phase-note-card {
    background: rgba(244, 152, 25, 0.08);
    border-color: rgba(244, 152, 25, 0.15);
}

/* Full Matrix Cards (8 levels grid) */
.matrix-card {
    background: var(--rm-card-bg);
    border: 1px solid var(--rm-card-border);
    border-radius: 18px;
    box-shadow: var(--rm-shadow);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}

.matrix-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--rm-shadow-hover);
    border-color: var(--rm-primary);
}

.matrix-level-tag {
    font-size: 0.68rem;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 50px;
}

.matrix-score-pill {
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--rm-accent);
    background: rgba(244, 152, 25, 0.12);
    padding: 2px 8px;
    border-radius: 50px;
}

.matrix-desc {
    color: var(--rm-text-sub);
    line-height: 1.5;
}

/* Bottom CTA Banner */
.roadmap-bottom-cta {
    background: linear-gradient(135deg, #16538E 0%, #0F3359 60%, #0A1E35 100%);
    border-radius: 24px;
    box-shadow: 0 16px 40px rgba(22, 83, 142, 0.25);
    position: relative;
    overflow: hidden;
}

.roadmap-bottom-cta::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(244, 152, 25, 0.25) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}

.btn-cta-highlight {
    background: #ffffff;
    color: #16538E;
    border: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-cta-highlight:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 255, 255, 0.3);
    color: #0d1c38;
}

[data-theme="dark"] .btn-cta-highlight {
    background: #F49819;
    color: #ffffff;
}

[data-theme="dark"] .btn-cta-highlight:hover {
    background: #e65c00;
    color: #ffffff;
}

/* Buttons */
.btn-outline-primary-custom {
    border: 2px solid var(--rm-primary);
    color: var(--rm-primary);
    border-radius: 50px;
    background: transparent;
    transition: all 0.2s ease;
}

.btn-outline-primary-custom:hover {
    background: var(--rm-primary);
    color: #fff;
}

[data-theme="dark"] .btn-outline-primary-custom {
    border-color: var(--rm-accent);
    color: var(--rm-accent);
}

[data-theme="dark"] .btn-outline-primary-custom:hover {
    background: var(--rm-accent);
    color: #121620;
}

.btn-custom {
    border-radius: 50px;
}

/* Action buttons in Path Finder Result Box */
.btn-finder-action {
    border-radius: 50px;
    font-size: 0.86rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}
.btn-finder-outline {
    border: 1.5px solid var(--rm-primary);
    color: var(--rm-primary);
    background: transparent;
}
.btn-finder-outline:hover {
    background: var(--rm-primary);
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(22, 83, 142, 0.2);
}
.btn-finder-primary {
    background: linear-gradient(135deg, #16538E 0%, #F49819 100%) !important;
    color: #ffffff !important;
    border: none !important;
    box-shadow: 0 4px 14px rgba(244, 152, 25, 0.3);
}
.btn-finder-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(244, 152, 25, 0.45);
    color: #ffffff !important;
}

/* Dark mode for finder action buttons */
[data-theme="dark"] .btn-finder-outline {
    border-color: var(--rm-accent);
    color: var(--rm-accent);
}
[data-theme="dark"] .btn-finder-outline:hover {
    background: var(--rm-accent);
    color: #0c1629;
}
[data-theme="dark"] .btn-finder-primary {
    background: linear-gradient(135deg, #0284c7 0%, #f59e0b 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(245, 158, 11, 0.4);
}
[data-theme="dark"] .btn-finder-primary:hover {
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.6);
}

@media (max-width: 767.98px) {
    .roadmap-hero-title {
        font-size: 1.7rem;
    }
    .course-metrics-grid {
        grid-template-columns: 1fr;
    }
    .course-phase-timeline {
        padding-left: 36px;
    }
    .phase-node-marker {
        left: -36px;
        width: 32px;
        height: 32px;
        font-size: 0.75rem;
    }
    .phase-node-content {
        margin-left: 4px;
        padding: 12px 14px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Interactive Course Stepper Switching
    const tabButtons = document.querySelectorAll('.stepper-tab-btn');
    const showcasePanels = document.querySelectorAll('.course-showcase-panel');

    function switchActiveCourse(courseId) {
        // Tab buttons
        tabButtons.forEach(btn => {
            if (btn.dataset.courseId === String(courseId)) {
                btn.classList.add('active');
                btn.setAttribute('aria-selected', 'true');
                btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            } else {
                btn.classList.remove('active');
                btn.setAttribute('aria-selected', 'false');
            }
        });

        // Showcase panels
        showcasePanels.forEach(panel => {
            if (panel.dataset.courseId === String(courseId)) {
                panel.classList.add('active');
            } else {
                panel.classList.remove('active');
            }
        });
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const courseId = this.dataset.courseId;
            switchActiveCourse(courseId);
        });
    });

    // Matrix switch cards & buttons (from the 8 cards overview grid)
    document.querySelectorAll('.matrix-card').forEach(card => {
        card.style.cursor = 'pointer';
        card.addEventListener('click', function(e) {
            const courseId = this.dataset.targetCourse;
            if (courseId) {
                switchActiveCourse(courseId);
                const stepperSection = document.getElementById('courseStepperSection');
                if (stepperSection) {
                    stepperSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    document.querySelectorAll('.btn-matrix-switch').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const courseId = this.dataset.courseId;
            if (courseId) {
                switchActiveCourse(courseId);
                const stepperSection = document.getElementById('courseStepperSection');
                if (stepperSection) {
                    stepperSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    // Auto-scroll to selected course when ?course_id=... is present in URL
    const urlParams = new URLSearchParams(window.location.search);
    const paramCourseId = urlParams.get('course_id');
    if (paramCourseId) {
        switchActiveCourse(paramCourseId);
        setTimeout(() => {
            const stepperSection = document.getElementById('courseStepperSection');
            if (stepperSection) {
                stepperSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }, 150);
    }

    // 2. Pre-select Course in Register Modal when clicking 'Đăng ký khóa này'
    document.querySelectorAll('.btn-register-course').forEach(btn => {
        btn.addEventListener('click', function() {
            const courseId = this.dataset.courseId;
            const courseName = this.dataset.courseName || '';
            const selectEl = document.getElementById('modalRegisterCourse');
            if (selectEl && courseId) {
                selectEl.value = String(courseId);
                selectEl.dispatchEvent(new Event('change'));
            }
            const modalTitleEl = document.getElementById('registerModalLabel');
            if (modalTitleEl && courseName) {
                modalTitleEl.textContent = '';
                const titleIcon = document.createElement('i');
                titleIcon.className = 'fas fa-pen-nib text-warning me-2';
                modalTitleEl.appendChild(titleIcon);
                modalTitleEl.appendChild(document.createTextNode('Đăng Ký Khóa Học: ' + courseName));
            }
            const reasonEl = document.querySelector('#modalRegisterForm textarea[name="reason"]');
            if (reasonEl && courseName) {
                reasonEl.value = `Tôi quan tâm và muốn đăng ký khóa học: ${courseName}. Mong trung tâm tư vấn lịch học và ưu đãi mới nhất!`;
            }
        });
    });

    // 3. Interactive Path Finder Logic
    const currentScoreEl = document.getElementById('finderCurrentScore');
    const targetScoreEl = document.getElementById('finderTargetScore');
    const summaryBadgeEl = document.getElementById('finderSummaryBadge');
    const totalCoursesEl = document.getElementById('finderTotalCourses');
    const totalSessionsEl = document.getElementById('finderTotalSessions');
    const estTimeEl = document.getElementById('finderEstTime');
    const courseFlowEl = document.getElementById('finderCourseFlow');
    const btnFocusFirst = document.getElementById('btnFocusFirstCourse');
    const btnRegisterSuggested = document.getElementById('btnRegisterSuggested');

    // Build courses metadata in JS from DOM
    const coursesData = [];
    tabButtons.forEach(btn => {
        coursesData.push({
            id: parseInt(btn.dataset.courseId, 10),
            name: btn.querySelector('.stepper-tab-title').textContent.trim(),
            entry: parseFloat(btn.dataset.entry) || 0,
            target: parseFloat(btn.dataset.target) || 7.5,
            duration: parseInt(btn.dataset.duration, 10) || 20
        });
    });

    let calculatedCourseIds = [];

    function updatePathFinder() {
        if (!currentScoreEl || !targetScoreEl) return;

        let currentScore = parseFloat(currentScoreEl.value) || 0;
        let targetScore = parseFloat(targetScoreEl.value) || 6.5;

        // Auto validate: target must be higher than current
        if (targetScore <= currentScore) {
            const targetOpts = Array.from(targetScoreEl.options);
            const higherOpt = targetOpts.find(opt => parseFloat(opt.value) > currentScore);
            if (higherOpt) {
                higherOpt.selected = true;
                targetScore = parseFloat(higherOpt.value);
            }
        }

        // Enable / Disable options to prevent invalid combinations
        Array.from(targetScoreEl.options).forEach(opt => {
            const val = parseFloat(opt.value);
            opt.disabled = (val <= currentScore);
        });

        // Filter sequence of courses
        const sequence = coursesData.filter(c => {
            return c.target > currentScore && c.entry < targetScore;
        });

        calculatedCourseIds = sequence.map(c => c.id);

        let totalSessions = 0;
        sequence.forEach(c => {
            totalSessions += (c.duration || 20);
        });

        const estMonths = Math.max(1, Math.round(totalSessions / 11));

        totalCoursesEl.textContent = sequence.length;
        totalSessionsEl.textContent = totalSessions;
        estTimeEl.textContent = `~ ${estMonths} - ${estMonths + 2}`;
        summaryBadgeEl.textContent = `${sequence.length} Khóa liên hoàn`;

        // Render course chips
        courseFlowEl.textContent = '';
        if (sequence.length === 0) {
            const emptySpan = document.createElement('span');
            emptySpan.className = 'text-muted small';
            emptySpan.textContent = 'Bạn đã đạt mức điểm mục tiêu hoặc vượt mức đào tạo chuẩn. Hãy liên hệ hotline để được cố vấn 1:1!';
            courseFlowEl.appendChild(emptySpan);
        } else {
            sequence.forEach((c, idx) => {
                const chip = document.createElement('span');
                chip.className = 'finder-chip';
                const checkIcon = document.createElement('i');
                checkIcon.className = 'fas fa-check-circle text-success me-1';
                chip.appendChild(checkIcon);
                chip.appendChild(document.createTextNode(`${c.name} (${c.entry} → ${c.target})`));
                chip.title = `Nhấn để xem chi tiết ${c.name}`;
                chip.addEventListener('click', () => {
                    switchActiveCourse(c.id);
                    const el = document.getElementById('courseStepperSection');
                    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
                courseFlowEl.appendChild(chip);

                if (idx < sequence.length - 1) {
                    const arrow = document.createElement('i');
                    arrow.className = 'fas fa-arrow-right finder-arrow';
                    courseFlowEl.appendChild(arrow);
                }
            });
        }
    }

    if (currentScoreEl && targetScoreEl) {
        currentScoreEl.addEventListener('change', updatePathFinder);
        targetScoreEl.addEventListener('change', updatePathFinder);
        updatePathFinder();
    }

    if (btnFocusFirst) {
        btnFocusFirst.addEventListener('click', function() {
            if (calculatedCourseIds.length > 0) {
                switchActiveCourse(calculatedCourseIds[0]);
                const el = document.getElementById('courseStepperSection');
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

    if (btnRegisterSuggested) {
        btnRegisterSuggested.addEventListener('click', function() {
            // 1. Lấy thông tin điểm hiện tại & mục tiêu đã chọn
            const currentText = currentScoreEl ? currentScoreEl.options[currentScoreEl.selectedIndex].text : '0.0';
            const targetText = targetScoreEl ? targetScoreEl.options[targetScoreEl.selectedIndex].text : '6.5';
            const currentScore = parseFloat(currentScoreEl ? currentScoreEl.value : 0) || 0;
            const targetScore = parseFloat(targetScoreEl ? targetScoreEl.value : 6.5) || 6.5;

            // 2. Lọc chuỗi khóa học đề xuất
            const sequence = coursesData.filter(c => c.target > currentScore && c.entry < targetScore);
            const courseNames = sequence.map(c => c.name);
            const firstCourseId = sequence.length > 0 ? sequence[0].id : (calculatedCourseIds[0] || '');

            let totalSessions = 0;
            sequence.forEach(c => { totalSessions += (c.duration || 20); });
            const estMonths = Math.max(1, Math.round(totalSessions / 11));

            // 3. Tự động chọn Khóa học xuất phát trong dropdown modal
            const selectEl = document.getElementById('modalRegisterCourse');
            if (selectEl && firstCourseId) {
                selectEl.value = String(firstCourseId);
                selectEl.dispatchEvent(new Event('change'));
            }

            // 4. Cập nhật tiêu đề Modal thể hiện rõ Tư vấn lộ trình
            const modalTitleEl = document.getElementById('registerModalLabel');
            if (modalTitleEl) {
                modalTitleEl.textContent = '';
                const routeIcon = document.createElement('i');
                routeIcon.className = 'fas fa-route text-warning me-2';
                modalTitleEl.appendChild(routeIcon);
                modalTitleEl.appendChild(document.createTextNode(`Tư Vấn Lộ Trình: ${currentScore} → ${targetScore} Band`));
            }

            // 5. Tự động điền chi tiết lộ trình vào textarea "Ghi chú / mục tiêu học"
            const reasonEl = document.querySelector('#modalRegisterForm textarea[name="reason"]');
            if (reasonEl) {
                reasonEl.value = `[ĐĂNG KÝ TƯ VẤN LỘ TRÌNH IELTS]
- Trình độ hiện tại: ${currentText}
- Mục tiêu kỳ vọng: ${targetText}
- Chuỗi khóa học đề xuất (${sequence.length} khóa): ${courseNames.join(' -> ')}
- Dự kiến: ${totalSessions} buổi học (~${estMonths} - ${estMonths + 2} tháng)
Tôi muốn được tư vấn chi tiết lộ trình học này và đăng ký bài kiểm tra trình độ đầu vào.`;
            }

            // 6. Hiển thị modal một cách an toàn
            const modalEl = document.getElementById('registerModal');
            if (modalEl && window.bootstrap) {
                const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
                modalInstance.show();
            }
        });
    }

    // Reset tiêu đề Modal khi đóng lại
    const modalEl = document.getElementById('registerModal');
    if (modalEl) {
        modalEl.addEventListener('hidden.bs.modal', function() {
            const modalTitleEl = document.getElementById('registerModalLabel');
            if (modalTitleEl) {
                modalTitleEl.textContent = 'Đăng ký học';
            }
        });
    }
});
</script>
