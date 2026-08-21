<?php
// Mảng dữ liệu đặc tả chi tiết của 8 khóa học cốt lõi
$courseDetailsData = [
    'BEGINNER' => [
        'description' => 'Khóa học được thiết kế đặc biệt dành cho các học viên mất gốc, phát âm chưa chuẩn, còn sai nhiều âm cơ bản, không nắm được các nguyên tắc về phát âm, nhấn trọng âm và ngữ điệu. Khóa học sẽ giúp các bạn trang bị nền tảng tiếng Anh vững chắc ở cả 03 thành tố: Từ vựng, Ngữ âm, Ngữ pháp.',
        'benefits' => [
            'Hình thành phương pháp học tập phù hợp, động lực học tiếng Anh để đạt các mục tiêu cao hơn.',
            'Củng cố lại nền tảng, tạo hứng thú và tự tin nói tiếng Anh ở mức độ cơ bản.',
            '17 chủ điểm ngữ pháp tiếng Anh cơ bản cho học sinh THCS, THPT kèm lượng từ vựng theo 10 chủ đề từ vựng trong cuộc sống.',
            'Nắm chắc tối thiểu 200 từ vựng về các chủ đề thông dụng, quen thuộc trong đời sống.'
        ],
        'target_goal' => 'Không đặt mục tiêu quá nặng về học thuật mà mục tiêu cao nhất là TÌM KIẾM ĐAM MÊ, giúp các em vượt qua nỗi sợ với môn học tiếng Anh.',
        'duration_text' => '17 buổi học (25.5 giờ)',
        'textbook' => 'Basic English for Beginner',
        'syllabus' => '17 buổi (15 buổi học + 1 buổi midterm test + 1 buổi final test)',
        'vocabulary' => '200 từ vựng căn bản về các chủ đề thông dụng, quen thuộc trong đời sống.',
        'grammar' => '17 chủ điểm ngữ pháp căn bản.',
        'pronunciation' => 'Làm quen bảng phiên âm quốc tế IPA. Tìm hiểu nguyên tắc trọng âm, nối âm và ngữ điệu trong tiếng Anh.',
        'skills' => 'Làm quen với các kỹ năng ở mức cơ bản trong các chủ đề khá quen thuộc trong cuộc sống hằng ngày.',
        'tests' => [
            'Mini skill test (online and offline): 10 tests',
            'Midterm test + Final test (offline): 2 tests'
        ],
        'extra_services' => 'Bổ trợ: 1 buổi/tuần',
        'class_model' => [
            'ratio' => '1 giảng viên - (10-12) học viên',
            'rules' => [
                'Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.',
                'Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.',
                'Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.',
                'Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.'
            ]
        ],
        'materials' => ['Elementary Solutions', 'Primary Grammar']
    ],
    'PRE' => [
        'description' => 'Khóa học được thiết kế đặc biệt dành cho các học viên chưa có phương pháp học tập hiệu quả, không biết phải thu thập vốn từ như thế nào, chưa biết bắt đầu từ đâu. Khóa học sẽ giúp các bạn trang bị nền tảng tiếng Anh vững ở cả 3 thành tố: Từ vựng, Ngữ âm và Ngữ pháp.',
        'benefits' => [
            'Tiếp cận gần hơn với môn học tiếng Anh của mình.',
            'Các kỹ năng như phát âm cơ bản, củng cố thêm vốn từ vựng, làm quen việc phát âm và các phản xạ trong giao tiếp sẽ dần được hoàn thiện.',
            'Trang bị thêm nhiều kiến thức, tự tin, phát triển bản thân và thoải mái tham gia các hoạt động ngoại khóa giao lưu trong môi trường tiếng Anh.'
        ],
        'target_goal' => 'Học viên được xây dựng nền tảng tiếng Anh vững chắc, tự tin đạt trình độ từ 3.0 IELTS trở lên.',
        'duration_text' => '27 buổi học (54 giờ)',
        'textbook' => 'Solutions Elementary (Oxford), Mc Millan IELTS Introduction,…',
        'syllabus' => '27 buổi (25 buổi học + 1 buổi midterm test + 1 buổi final test)',
        'vocabulary' => '300 từ vựng thuộc 15 chủ điểm thường xuyên xuất hiện trong bài thi IELTS.',
        'grammar' => '10 chủ điểm ngữ pháp căn bản nhất phục vụ cho bài thi IELTS.',
        'pronunciation' => 'Luyện tập 44 âm quan trọng trong IPA. Mở rộng phát âm về quy tắc trọng âm, nối âm và ngữ điệu trong tiếng Anh.',
        'skills' => 'Làm quen với các dạng bài cơ bản nhất trong bài thi IELTS.',
        'tests' => [
            'Mini skill test (online and offline): 15 tests',
            'Midterm test + Final test (offline): 2 tests'
        ],
        'extra_services' => 'Bổ trợ: 1 buổi/tuần',
        'class_model' => [
            'ratio' => '1 giảng viên - (10-12) học viên',
            'rules' => [
                'Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.',
                'Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.',
                'Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.',
                'Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.'
            ]
        ],
        'materials' => [
            'Listen carefully, Basic tactics for Listening',
            'Basic Reading',
            'Pronunciation in Use, Grammar in Use'
        ]
    ],
    'FRESHMAN' => [
        'description' => 'Khóa học được thiết kế đặc biệt dành cho các học viên từng tiếp xúc với IELTS nhưng không nắm rõ được cấu trúc bài thi, ngữ pháp còn yếu, chưa biết cách nhận dạng và sử dụng các cấu trúc câu phổ biến; kỹ năng Nghe chưa tốt, chưa nắm bắt được thông tin; kỹ năng Đọc gặp nhiều khó khăn, hạn chế, khó hiểu. Khóa học sẽ giúp các bạn học viên đạt điểm 3.5-4.0 IELTS, trang bị nền tảng tiếng Anh cơ bản cho cả 4 kỹ năng.',
        'benefits' => [
            'Khóa học xây dựng nền tảng kiến thức vững chắc, giúp định hình cấu trúc bài thi IELTS và bước đầu xây dựng các kỹ năng Nghe - Nói - Đọc - Viết.',
            'Củng cố và hoàn thiện các phần ngữ pháp quan trọng của IELTS.',
            'Cải thiện khả năng phát âm, giúp học viên có khả năng phát triển ý tưởng và tăng cường khả năng phản xạ nói tiếng Anh trôi chảy về các chủ đề trong bài thi IELTS.',
            'Sử dụng nhiều tài liệu và gói học bổ trợ như: tài liệu bổ trợ, giáo viên hướng dẫn bổ trợ giúp học viên có thêm nhiều thời gian học tập.'
        ],
        'target_goal' => 'Học viên đạt được trình độ 3.5 IELTS trở lên.',
        'duration_text' => '20 buổi học (40 giờ)',
        'textbook' => 'Mindset Foundation (Cambridge), Get Ready for IELTS, Mc Millan IELTS Foundation,...',
        'syllabus' => '20 buổi (18 buổi học + 1 buổi midterm test + 1 buổi final test)',
        'vocabulary' => '300 từ vựng thuộc 15 chủ điểm thường xuyên xuất hiện trong bài thi IELTS.',
        'grammar' => 'Nắm vững nội dung chủ điểm như: thì, cấu trúc câu, mệnh đề quan hệ, từ nối, phân biệt các dạng từ: danh từ-động từ-tính từ, trạng từ, giới từ…',
        'pronunciation' => '34 âm quan trọng trong IPA. Nguyên tắc trọng âm trong tiếng Anh. Cách sử dụng nhịp điệu trong tiếng Anh.',
        'skills' => 'Làm quen với các dạng bài cơ bản của bài thi IELTS, tiếp cận với những dạng câu hỏi thường gặp trong phần thi Listening, Reading. Luyện tập nói cơ bản với một số chủ điểm quen thuộc trong cuộc sống. Ngoài ra sẽ luyện tập viết các câu cơ bản và note-taking trong quá trình học.',
        'tests' => [
            'Mini skill test (online and offline): 15 tests',
            'Midterm test + Final test (offline): 2 tests'
        ],
        'extra_services' => 'Bổ trợ: 1 buổi/tuần',
        'class_model' => [
            'ratio' => '1 giảng viên - (10-12) học viên',
            'rules' => [
                'Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.',
                'Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.',
                'Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.',
                'Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.'
            ]
        ],
        'materials' => [
            'Mindset Foundation',
            'Select Readings Pre-Intermediate',
            'Develop Listening'
        ]
    ],
    'SOPHOMORE' => [
        'description' => 'Khóa học trang bị cho các bạn học viên kiến thức Anh ngữ sâu rộng, phát triển đồng bộ các kỹ năng cả về từ vựng, ngữ pháp, phát âm chuẩn để có thể thành thạo sử dụng tiếng Anh. Giúp học viên xây dựng nền tảng tiếng Anh học thuật vững chắc.',
        'benefits' => [
            'Luyện tập khả năng phát âm khó và phức tạp hơn như nối âm, ngữ điệu, nói câu dài và đoạn văn.',
            'Tích lũy từ vựng học thuật nâng cao theo chủ đề.',
            'Cải thiện hệ thống ngữ pháp nâng cao sử dụng trong IELTS.',
            'Làm quen các dạng đề cơ bản của đề thi IELTS.',
            'Thành thạo kỹ thuật bắt "Keyword" trong bài Reading.',
            'Luyện thi 4 kỹ năng: Nghe, Nói, Đọc, Viết ở mức độ trung bình, phù hợp với học viên trình độ IELTS đầu vào 3.5-4.0 IELTS.'
        ],
        'target_goal' => 'Học viên đạt được trình độ 4.5 IELTS trở lên.',
        'duration_text' => '20 buổi học (40 giờ)',
        'textbook' => 'Mindset For IELTS (Cambridge), Bridge to IELTS, IELTS Express, National GeoGraphic IELTS Express (Intermediate & Upper - Intermediate),…',
        'syllabus' => '20 buổi (18 buổi học + 1 buổi midterm test + 1 buổi final test)',
        'vocabulary' => '300 từ vựng thuộc 10 chủ đề phổ biến khác nhau: daily life, house and home, travel and holidays, food, health and medicine, language,...',
        'grammar' => 'Hệ thống các điểm ngữ pháp căn bản cho bài thi IELTS. Cung cấp các hướng dẫn ngữ pháp quan trọng từ đại học Cambridge. Học viên được thực hành qua các bài tập về các về: thì của động từ, số đếm, câu điều kiện, mệnh đề, ...',
        'pronunciation' => 'Chuẩn hóa hệ thống phát âm, sắp xếp ý tưởng, vận dụng từ vựng, đặc biệt nhấn mạnh vào những phần học viên hay mắc lỗi.',
        'skills' => 'Học viên sẽ được làm quen với các dạng câu hỏi khác nhau trong phần thi IELTS Listening và IELTS Reading: Gap fills, multiple choice, classification, labeling a diagram,… và một số chiến lược làm bài cơ bản. Luyện tập nói những câu cơ bản trong chủ đề hằng ngày hay xuất hiện ở phần Part 1 IELTS Speaking. Giới thiệu về Writing task 1, thực hành viết câu đơn giản và note-taking trong quá trình học. Học viên được luyện cách so sánh đơn giản và miêu tả thông tin từ biểu đồ.',
        'tests' => [
            'Mini skill test (online and offline): 15 tests',
            'Midterm test + Final test (offline): 2 tests'
        ],
        'extra_services' => 'Bổ trợ: 1 buổi/tuần',
        'class_model' => [
            'ratio' => '1 giảng viên - (10-12) học viên',
            'rules' => [
                'Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.',
                'Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.',
                'Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.',
                'Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.'
            ]
        ],
        'materials' => [
            'Mindset for IELTS 1',
            'Complete IELTS band 4.0-5.0'
        ]
    ],
    'JUNIOR' => [
        'description' => 'Khóa học dành cho các bạn học viên mong muốn chinh phục IELTS 5.5-6.0, phát triển tất cả các kỹ năng toàn diện để học viên dễ dàng nâng cao điểm số IELTS của mình.',
        'benefits' => [
            'Khóa học được thiết kế đặc biệt, tập trung vào luyện thi đọc học thuật, viết luận văn, phát triển kỹ năng nghe - nói, giúp học viên xây dựng được chiến lược làm bài thi hiệu quả.',
            'Học viên được trải nghiệm các bài thi thử thường xuyên theo tuần/ quý, từ đó dễ dàng chinh phục mục tiêu 4.5 - 6.0 IELTS.',
            'Cải thiện từ vựng, ngữ pháp, phát âm IELTS và sự linh hoạt khi áp dụng Speaking & Writing.',
            'Cải thiện khả năng Listening thông qua luyện tập các dạng đề chính.',
            'Tập trung cải thiện từ vựng và sự thành thạo khi luyện Speaking.',
            'Phân tích và áp dụng thành thạo kỹ thuật làm bài Reading & Listening cho tất cả các dạng đề.'
        ],
        'target_goal' => 'Học viên đạt được trình độ 5.5 IELTS trở lên.',
        'duration_text' => '30 buổi học (60 giờ)',
        'textbook' => 'Mindset for IELTS (Cambridge), Complete IELTS, Cambridge 10-17,…',
        'syllabus' => '30 buổi (28 buổi học + 1 buổi midterm test + 1 buổi final test)',
        'vocabulary' => '150 từ vựng thuộc 08 chủ đề phổ biến khác nhau: relationships, places and building, food and drink, leisure time, nature world,...',
        'grammar' => 'Hệ thống các điểm ngữ pháp căn bản cho bài thi IELTS: thì của động từ, số đếm, câu điều kiện, mệnh đề.... cung cấp các hướng dẫn ngữ pháp quan trọng từ đại học Cambridge.',
        'pronunciation' => 'Chuẩn hóa hệ thống phát âm, sắp xếp ý tưởng, vận dụng từ vựng, đặc biệt nhấn mạnh vào những phần học viên hay mắc lỗi.',
        'skills' => 'Học viên sẽ được thực hành với các dạng câu hỏi khác nhau trong phần thi IELTS Listening và IELTS Reading: Gap fills, multiple choice, classification, labeling a diagram,… và một số chiến lược làm bài hiệu quả. Tập trung chuyên sâu vào Speaking part 1 và 2. Hướng dẫn chiến thuật làm bài, cấu trúc câu trả lời, sắp xếp ý tưởng, sử dụng từ vựng. Ngoài ra, học viên được giới thiệu cơ bản về part 3 trong thời gian thực hành trên lớp. Khóa học giới thiệu về Writing task 1, task 2 và chiến lược làm bài cơ bản. Luyện tập viết task 1 cho 2 dạng: pie chart và line/bar graph dưới dạng các câu so sánh cơ bản. Thực hành viết task 2 dạng Problem – Solution.',
        'tests' => [
            'Mini skill test (online and offline): 20 tests',
            'Midterm test + Final test (offline): 2 tests'
        ],
        'extra_services' => 'Bổ trợ: 1 buổi/tuần',
        'class_model' => [
            'ratio' => '1 giảng viên - (10-12) học viên',
            'rules' => [
                'Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.',
                'Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.',
                'Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.',
                'Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.'
            ]
        ],
        'materials' => [
            'Mindset for IELTS 2',
            'Complete IELTS band 5.0-6.5',
            'Cambridge IELTS (10-17)'
        ]
    ],
    'SENIOR' => [
        'description' => 'Khóa học giúp tối ưu hóa điểm thi từng kỹ năng chuyên nghiệp, phát triển toàn diện cả 4 kỹ năng Nghe, Nói, Đọc, Viết qua việc cọ xát liên tục bằng các bài thi thử, phát triển vốn từ vựng theo chủ đề, từ đó tăng cường khả năng nghe, nói, phản xạ Anh ngữ và tự tin đối diện với giám khảo chấm thi, dễ dàng chinh phục mục tiêu.',
        'benefits' => [
            'Tăng tốc cải thiện hệ thống từ vựng, ngữ pháp và phát âm để tăng tốc điểm số.',
            'Tăng cường và cải thiện khả năng Listening thông qua luyện tập tăng tốc độ nghe và luyện tập các dạng đề.',
            'Tăng cường khả năng Speaking với tất cả các topic thông dụng nhất; luyện nói, thuyết trình, thảo luận các chủ đề chính.',
            'Áp dụng chiến lược, chiến thuật đơn giản, đạt điểm cao trong quá trình làm đề thi.',
            'Sử dụng nhiều tài liệu và gói học bổ trợ như: tài liệu bổ trợ, giáo viên hướng dẫn bổ trợ giúp học viên có thêm nhiều thời gian học.'
        ],
        'target_goal' => 'Học viên đạt được trình độ 6.5 IELTS trở lên.',
        'duration_text' => '35 buổi học (70 giờ)',
        'textbook' => 'Mindset for IELTS (Cambridge), Complete IELTS, Cambridge 10-17, National Geographic Achieve IELTS 1,….',
        'syllabus' => '35 buổi (33 buổi học + 1 buổi midterm test + 1 buổi final test)',
        'vocabulary' => 'Phát triển vốn từ vựng với các chủ đề thường gặp xuyên suốt 35 bài học tại lớp. Cung cấp các từ vựng phổ biến bổ trợ luyện tập Speaking.',
        'grammar' => 'Bổ sung những điểm ngữ pháp nâng cao, xen kẽ các điểm ngữ pháp cần thiết giúp nâng cao điểm Writing và Speaking trên 6.5.',
        'pronunciation' => 'Chuẩn hóa hệ thống phát âm, sắp xếp ý tưởng, vận dụng từ vựng, đặc biệt nhấn mạnh vào những phần học viên hay mắc lỗi.',
        'skills' => 'Toàn bộ các dạng câu hỏi trong bài thi Listening và Reading đều được luyện tập theo các chủ đề với độ dài và độ khó như bài thi thật. Học viên được luyện tập cả 3 phần trong bài thi Speaking vào mỗi buổi học nhằm biết được phương pháp hình thành nên bài nói theo đúng format bài thi IELTS. Hướng dẫn nhận dạng tất cả các dạng câu hỏi và cách thức xây dựng câu trả lời để đạt điểm tối đa trong phần thi Speaking. Khóa học sẽ tập trung vào tất cả các dạng bài Writing reports và essays, cách sử dụng các điểm từ ngữ để làm bài viết trở nên mượt mà hơn và xây dựng được vốn từ vựng theo từng chủ đề. Học viên sẽ được thực hành 6 bài viết Task 1 và 4 bài viết Task 2 do giảng viên trực tiếp chấm điểm và nhận xét.',
        'tests' => [
            'Mini skill test (online and offline): 25 tests',
            'Midterm test + Final test (offline): 2 tests'
        ],
        'extra_services' => 'Bổ trợ: 1 buổi/tuần',
        'class_model' => [
            'ratio' => '1 giảng viên - (9-10) học viên',
            'rules' => [
                'Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.',
                'Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.',
                'Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.',
                'Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.'
            ]
        ],
        'materials' => [
            'Mindset for IELTS 3',
            'Complete IELTS band 6.5-7.5',
            'Cambridge IELTS (10-17)',
            'TEST builder 2'
        ]
    ],
    'EXPERT' => [
        'description' => 'Khóa học dành cho các bạn có vốn kiến thức tốt về cả tiếng Anh và format kỳ thi IELTS, mong muốn đạt mức điểm cao, sử dụng tiếng Anh trôi chảy hơn để phục vụ các mục đích đi du học, xin học bổng.',
        'benefits' => [
            'Khóa học tập trung phát triển các kỹ năng tiếng Anh học thuật nâng cao; Viết luận, Nghe, Nói, Phản xạ Anh ngữ.',
            'Khóa học tập trung vào luyện tập các dạng bài thi sát với bài thi thật và khó hơn, lạ hơn, để giúp học viên tự tin khi đi thi và đạt điểm số cao từ 7.0 – 7.5 trong kỳ thi IELTS.',
            'Học viên được chỉnh sửa Ngữ âm và luyện tập sử dụng các cách diễn đạt nâng cao một cách tự nhiên để đạt điểm số cao trong phần thi Nói.'
        ],
        'target_goal' => 'Học viên đạt được trình độ 7.0 IELTS trở lên.',
        'duration_text' => '20 buổi học (40 giờ)',
        'textbook' => 'Mindset for IELTS (Cambridge), Complete IELTS, Cambridge 10-17, McMillan Improve your Skills for IELTS 7.0,…',
        'syllabus' => '20 buổi (18 buổi học + 1 buổi midterm test + 1 buổi final test)',
        'vocabulary' => 'Phát triển vốn từ vựng với các chủ đề thường gặp xuyên suốt 20 bài học tại lớp. Cung cấp các từ vựng phổ biến bổ trợ luyện tập Speaking.',
        'grammar' => 'Bổ sung những điểm ngữ pháp nâng cao, xen kẽ các điểm ngữ pháp cần thiết giúp nâng cao điểm Writing và Speaking trên 7.0.',
        'pronunciation' => 'Chuẩn hóa hệ thống phát âm, sắp xếp ý tưởng, vận dụng từ vựng đắt giá, đặc biệt nhấn mạnh vào những phần học viên hay mắc lỗi.',
        'skills' => 'Toàn bộ các dạng câu hỏi trong bài thi Listening và Reading đều được luyện tập theo các chủ đề với độ dài và độ khó như bài thi thật. Học viên được luyện tập cả 3 phần trong bài thi Speaking vào mỗi buổi học nhằm biết được phương pháp hình thành nên bài nói theo đúng format bài thi IELTS. Hướng dẫn nhận dạng tất cả các dạng câu hỏi và cách thức xây dựng câu trả lời để đạt điểm tối đa trong phần thi Speaking. Khóa học sẽ tập trung vào tất cả các dạng bài Writing reports và essays, cách sử dụng các điểm từ ngữ để làm bài viết trở nên mượt mà hơn và xây dựng được vốn từ vựng theo từng chủ đề. Học viên sẽ được thực hành 6 bài viết Task 1 và 4 bài viết Task 2 do giảng viên trực tiếp chấm điểm và nhận xét.',
        'tests' => [
            'Mini skill test (online and offline): 15 tests',
            'Midterm test + Final test (offline): 2 tests'
        ],
        'extra_services' => 'Bổ trợ: 1 buổi/tuần',
        'class_model' => [
            'ratio' => '1 giảng viên - (9-10) học viên',
            'rules' => [
                'Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.',
                'Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.',
                'Học viên viết lại hoặc ghi âm lại bài nói nếu được giáo viên yêu cầu.',
                'Trong quá trình làm bài tập ở nhà, tất cả những thắc mắc đều được giáo viên trực tiếp giải đáp bằng điện thoại, email hoặc Zalo group lớp. Các câu hỏi dài hoặc cần ví dụ minh hoạ cụ thể sẽ được giải đáp bằng email.'
            ]
        ],
        'materials' => [
            'Mindset for IELTS 3',
            'Complete IELTS band 6.5-7.5',
            'Cambridge IELTS (10-17)',
            'TEST builder 2'
        ]
    ],
    'MASTER' => [
        'description' => 'Khóa học cung cấp cho các bạn học viên phương pháp, bí quyết làm bài ưu việt cho từng dạng bài thi cụ thể. Đồng thời, phát triển khả năng Anh ngữ vượt trội giúp học viên tự tin đi du học, tham gia giảng dạy hoặc phục vụ công việc.',
        'benefits' => [
            'Ôn luyện kỹ chiến dịch làm từng dạng bài trong đề thi IELTS, tập trung chuyên sâu vào 2 kỹ năng Speaking & Writing.',
            'Chú trọng phân tích các lỗi hay mắc phải ở band 6.5-7.0 IELTS để có hướng cải thiện để đạt được 7.5+ IELTS.',
            'Tăng ít nhất 700 từ vựng và cấu trúc ngữ pháp học thuật để đạt band 7.5+ IELTS.',
            'Thực hành luyện tập cả 4 kỹ năng ngay trên lớp.',
            'Áp dụng chiến lược, chiến thuật để đạt band 7.5+.',
            'Học viên được hoàn thiện ngữ âm, được giáo viên bản ngữ hướng dẫn các cách diễn đạt với ngôn ngữ và thành ngữ phong phú, nâng cao và tự nhiên.'
        ],
        'target_goal' => 'Học viên đạt được trình độ 7.5 IELTS trở lên.',
        'duration_text' => '20 buổi học (40 giờ)',
        'textbook' => 'Mindset for IELTS (Cambridge), Complete IELTS, Cambridge 10-17, McMillan Direct to IELTS,…',
        'syllabus' => '20 buổi (18 buổi học + 1 buổi midterm test + 1 buổi final test)',
        'vocabulary' => 'Nâng cấp 300 từ vựng theo chủ đề.',
        'grammar' => 'Bổ sung những điểm ngữ pháp nâng cao.',
        'pronunciation' => 'Nhấn mạnh vào những phần học viên hay mắc lỗi. Tham gia mock-test liên tục.',
        'skills' => 'Toàn bộ các dạng câu hỏi trong bài thi Listening và Reading đều được luyện tập theo các chủ đề với độ dài và độ khó như bài thi thật. Học viên sẽ được thực hành 8 bài viết Task 1 và 8 bài viết Task 2 do giảng viên trực tiếp chấm điểm và nhận xét.',
        'tests' => [
            'Mini skill test (online and offline): 15 tests',
            'Midterm test + Final test (offline): 2 tests'
        ],
        'extra_services' => 'Bổ trợ: 1 buổi/tuần',
        'class_model' => [
            'ratio' => '1 giảng viên - (5-6) học viên',
            'rules' => [
                'Học viên sau khi lên lớp phải hoàn thành đầy đủ bài tập về nhà trước buổi học kỹ năng đó tiếp theo.',
                'Trong mỗi buổi học, học viên được yêu cầu ghi chép theo chỉ dẫn của giảng viên. Học viên phải tích cực tham gia các hoạt động nhóm trên lớp để đạt kết quả tốt nhất.'
            ]
        ],
        'materials' => [
            'The official Cambridge Guide to IELTS',
            'Road to IELTS'
        ]
    ]
];

// Khớp tên khóa học để tìm khóa key phù hợp trong mảng trên
$matchedKey = null;
$upperName = mb_strtoupper($course['name']);
foreach (array_keys($courseDetailsData) as $key) {
    if (strpos($upperName, $key) !== false) {
        $matchedKey = $key;
        break;
    }
}
$details = $matchedKey ? $courseDetailsData[$matchedKey] : null;
?>

<div class="container py-5">
    <!-- Nút quay lại -->
    <div class="mb-4">
        <a href="<?= url('courses') ?>" class="btn btn-outline-secondary rounded-pill px-4 btn-sm">
            <i class="fa-solid fa-arrow-left me-2"></i> Quay lại danh sách
        </a>
    </div>

    <div class="row g-4">
        <!-- Cột trái: Chi tiết nội dung -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
                <span class="badge bg-primary-custom text-white align-self-start px-3 py-2 rounded-pill mb-3 text-uppercase fw-bold" style="font-size:0.75rem;">
                    Khóa học <?= e($course['level'] ?? 'IELTS') ?>
                </span>
                
                <h1 class="fw-bold text-dark mb-4 text-uppercase fs-2 fs-md-1" style="letter-spacing: -0.5px;">
                    <?= e($course['name']) ?>
                </h1>

                <?php if ($details): ?>
                    <!-- THÔNG TIN CHI TIẾT ĐƯỢC CẤU HÌNH -->
                    
                    <!-- Giới thiệu -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-secondary mb-3 border-bottom pb-2">Giới thiệu khóa học</h5>
                        <p class="text-secondary lh-lg" style="font-size: 1rem;">
                            <?= e($details['description']) ?>
                        </p>
                    </div>

                    <!-- Lợi ích khóa học -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-secondary mb-3 border-bottom pb-2">A. Lợi ích khóa học</h5>
                        <ul class="text-secondary lh-lg ps-3">
                            <?php foreach ($details['benefits'] as $benefit): ?>
                                <li><?= e($benefit) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Điểm mục tiêu -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-secondary mb-3 border-bottom pb-2">B. Điểm mục tiêu</h5>
                        <p class="text-secondary lh-lg">
                            <?= $details['target_goal'] ?>
                        </p>
                    </div>

                    <!-- Giáo trình -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-secondary mb-3 border-bottom pb-2">D. Giáo trình</h5>
                        <p class="text-secondary lh-lg">
                            <strong><?= e($details['textbook']) ?></strong>
                        </p>
                    </div>

                    <!-- Nội dung khóa học -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-secondary mb-3 border-bottom pb-2">E. Nội dung khóa học</h5>
                        <p class="text-secondary mb-3"><em>Giáo trình được biên soạn chi tiết, tổng hợp những kiến thức nền tảng nhất (<?= e($details['syllabus']) ?>).</em></p>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 25%;">Phần nội dung</th>
                                        <th>Mục tiêu đạt được / Kiến thức chủ đạo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Từ vựng</strong></td>
                                        <td><?= e($details['vocabulary']) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Ngữ pháp</strong></td>
                                        <td><?= e($details['grammar']) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Phát âm</strong></td>
                                        <td><?= e($details['pronunciation']) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Bốn kỹ năng<br>(Nghe, Nói, Đọc, Viết)</strong></td>
                                        <td><?= e($details['skills']) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Bảng các bài Test & Dịch vụ bổ trợ -->
                        <div class="row mt-3">
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light border-0 p-3 h-100">
                                    <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-file-signature text-orange me-2"></i>Các bài Kiểm tra (Test)</h6>
                                    <ul class="mb-0 ps-3 text-secondary" style="font-size:0.9rem;">
                                        <?php foreach ($details['tests'] as $test): ?>
                                            <li><?= e($test) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light border-0 p-3 h-100">
                                    <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-hand-holding-hand text-orange me-2"></i>Dịch vụ bổ trợ</h6>
                                    <ul class="mb-0 ps-3 text-secondary" style="font-size:0.9rem;">
                                        <li><?= e($details['extra_services']) ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- F. Mô hình lớp học -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-secondary mb-3 border-bottom pb-2">F. Mô hình lớp học</h5>
                        <p class="text-secondary mb-2"><strong>Mô hình:</strong> <?= e($details['class_model']['ratio']) ?>.</p>
                        <ul class="text-secondary lh-lg ps-3" style="font-size:0.95rem;">
                            <?php foreach ($details['class_model']['rules'] as $rule): ?>
                                <li><?= e($rule) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- G. Tài liệu học tập bổ trợ -->
                    <div>
                        <h5 class="fw-bold text-secondary mb-3 border-bottom pb-2">G. Tài liệu học tập bổ trợ</h5>
                        <ul class="text-secondary lh-lg ps-3">
                            <?php foreach ($details['materials'] as $material): ?>
                                <li><?= e($material) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                <?php else: ?>
                    <!-- THÔNG TIN CHO CÁC KHÓA HỌC KHÁC (Mặc định) -->
                    <div class="default-details">
                        <h5 class="fw-bold text-secondary mb-3 border-bottom pb-2">Giới thiệu khóa học</h5>
                        <p class="text-secondary lh-lg mb-4" style="white-space: pre-line; font-size: 1rem;">
                            <?= e($course['description'] ?? 'Chưa có thông tin giới thiệu chi tiết cho khóa học này.') ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Cột phải: Thông số chi tiết & CTA bên lề -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-lg-top" style="border-radius: 16px; top: 100px; z-index: 10;">
                <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom">Thông tin lớp học</h5>

                <div class="mb-3">
                    <span class="text-muted d-block small">Đầu vào yêu cầu</span>
                    <strong class="text-dark fs-5"><?= e($course['entry_score'] ?? 'Không yêu cầu') ?></strong>
                </div>

                <div class="mb-3">
                    <span class="text-muted d-block small">Mục tiêu đầu ra</span>
                    <strong class="text-orange fs-5 fw-bold"><?= $details ? strip_tags($details['target_goal']) : e($course['target_score'] ?? 'Chuẩn IELTS') ?></strong>
                </div>

                <div class="mb-3">
                    <span class="text-muted d-block small">Thời lượng học</span>
                    <strong class="text-dark fs-5"><?= $details ? e($details['duration_text']) : e($course['duration'] ?? 'Chưa cập nhật') . ' buổi' ?></strong>
                </div>

                <div class="mb-4">
                    <span class="text-muted d-block small">Học phí trọn gói</span>
                    <strong class="text-primary-custom fs-4 fw-black">
                        <?= number_format($course['price'] ?? 0) ?> VNĐ
                    </strong>
                </div>

                <!-- Nút CTA đăng ký -->
                <a href="<?= url('support/show') ?>" class="btn btn-primary-custom w-100 py-2.5 rounded-pill fw-bold text-uppercase shadow-sm">
                    Đăng ký tư vấn ngay
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.bg-primary-custom {
    background-color: #16538E !important;
}
.text-primary-custom {
    color: #16538E !important;
}
.text-orange {
    color: #F49819 !important;
}
[data-theme="dark"] .card {
    background: #161b27 !important;
    border: 1px solid rgba(255,255,255,0.05) !important;
}
[data-theme="dark"] .text-dark,
[data-theme="dark"] h1,
[data-theme="dark"] h5,
[data-theme="dark"] h6,
[data-theme="dark"] strong,
[data-theme="dark"] table th,
[data-theme="dark"] table td {
    color: #f1f5f9 !important;
}
[data-theme="dark"] .text-secondary {
    color: #cbd5e1 !important;
}
[data-theme="dark"] .text-primary-custom {
    color: #F49819 !important;
}
[data-theme="dark"] .table-light {
    background-color: #1e2433 !important;
}
[data-theme="dark"] .bg-light {
    background-color: #1e2433 !important;
}
</style>
