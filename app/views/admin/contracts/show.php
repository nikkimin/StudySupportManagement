<?php
$contract = $contract ?? [];
$user = $user ?? [];

$getValue = function($key) use ($user) {
    return !empty($user[$key]) ? htmlspecialchars($user[$key]) : '..........';
};

$contentData = !empty($contract['content']) ? json_decode($contract['content'], true) : [];
$getContent = function($key, $default = '..........') use ($contentData) {
    return !empty($contentData[$key]) ? htmlspecialchars($contentData[$key]) : $default;
};
?>
<style>
    .row { display: flex; flex-wrap: wrap; width: 100%; }
    .col-4 { width: 33.333333%; padding-right: 15px; }
    .col-5 { width: 41.666667%; padding-right: 15px; }
    .col-6 { width: 50%; padding-right: 15px; }
    .col-7 { width: 58.333333%; padding-right: 15px; }
    .col-8 { width: 66.666667%; padding-right: 15px; }
    .text-center { text-align: center; }
    .fw-bold { font-weight: bold; }
    .text-decoration-underline { text-decoration: underline; }
    .fst-italic { font-style: italic; }
    .text-danger { color: #dc3545; }
    .ms-3 { margin-left: 1rem; }
    .mb-0 { margin-bottom: 0 !important; }
    .mb-1 { margin-bottom: 0.25rem !important; }
    .mb-2 { margin-bottom: 0.5rem !important; }
    .mb-4 { margin-bottom: 1.5rem !important; }
    .mt-2 { margin-top: 0.5rem !important; }
    .mt-3 { margin-top: 1rem !important; }
    .mt-5 { margin-top: 3rem !important; }
</style>
<div style="max-width: 800px; margin: 0 auto; background: #fff; padding: 40px; box-shadow: 0 0 10px rgba(0,0,0,0.1); font-family: 'Times New Roman', serif;">

    <?php if ($contract['type'] === 'service'): ?>
        <!-- HỢP ĐỒNG DỊCH VỤ -->
        <div class="text-center mb-4">
            <h4 class="fw-bold mb-1" style="font-size: 16px;">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</h4>
            <h5 class="fw-bold text-decoration-underline mb-4" style="font-size: 15px;">Độc lập - Tự do - Hạnh Phúc</h5>
            
            <h2 class="fw-bolder" style="font-size: 20px;">HỢP ĐỒNG DỊCH VỤ</h2>
            <p>Số: IE.../.../<?= date('Y') ?>/HĐDV/LL</p>
            <p><em>"Về việc: Luyện thi IELTS"</em></p>
        </div>

        <div style="font-size: 14px; line-height: 1.6; text-align: justify;">
            <p class="mb-1"><em>- Căn cứ Bộ luật Dân sự số 91/2015/QH13 ngày 24/11/2015;</em></p>
            <p class="mb-1"><em>- Căn cứ Luật Thương mại số 36/2005/QH11 ngày 14/6/2005;</em></p>
            <p class="mb-1"><em>- Căn cứ Nghị định số 46/2017/NĐ-CP ngày 21/4/2017;</em></p>
            <p class="mb-1"><em>- Căn cứ thông tư 21/2018/TT-BGDĐT ngày 24/8/2018;</em></p>
            <p class="mb-1"><em>- Căn cứ nhu cầu và khả năng cung cấp dịch vụ của hai bên;</em></p>
            <p class="mt-3">Hôm nay, ngày <?= date('d') ?> tháng <?= date('m') ?> năm <?= date('Y') ?>, chúng tôi gồm :</p>
            
            <p class="fw-bold text-decoration-underline mb-1 mt-2">BÊN A (Bên cung ứng dịch vụ):</p>
            <p class="fw-bold mb-0">CÔNG TY CỔ PHẦN GIÁO DỤC LOGIN LANGUAGE</p>
            <p class="fw-bold mb-0">TRUNG TÂM NGOẠI NGỮ LOGIN</p>
            <p class="mb-0">Người đại diện: Ông NGUYỄN DUY HIẾU</p>
            <p class="mb-0">Chức vụ: Giám đốc</p>
            <p class="mb-0">Địa chỉ: Số 92 Nguyễn Đức Cảnh, phường Lê Chân, thành phố Hải Phòng</p>
            <p class="mb-0">Mã số doanh nghiệp: 0202235491</p>
            <table style="width: 100%; border: none; margin-bottom: 5px;">
                <tr>
                    <td style="width: 50%; border: none; padding: 0;"><p class="mb-0">ĐT: 0358.648.248</p></td>
                    <td style="width: 50%; border: none; padding: 0;"><p class="mb-0">Email: ieltslogin.haiphong@gmail.com</p></td>
                </tr>
            </table>

            <p class="fw-bold text-decoration-underline mb-1 mt-2">BÊN B (Bên sử dụng dịch vụ):</p>
            <table style="width: 100%; border: none; margin-bottom: 5px;">
                <tr>
                    <td style="width: 65%; border: none; padding: 0;"><p class="mb-0">Họ tên học viên: <strong><?= $getValue('full_name') ?></strong></p></td>
                    <td style="width: 35%; border: none; padding: 0;"><p class="mb-0">Sinh ngày: <strong><?= !empty($user['birth_date']) ? date('d/m/Y', strtotime($user['birth_date'])) : '...' ?></strong></p></td>
                </tr>
            </table>
            <p class="mb-1">Số CMND/CCCD/HC: <strong><?= $getValue('identity_card') ?></strong></p>
            <p class="mb-1">HKTT: <strong><?= $getValue('address') ?></strong></p>
            <p class="mb-1">Điện thoại: <strong><?= $getValue('phone') ?></strong></p>
            <p class="mb-1">Email: <strong><span class="text-danger"><?= $getValue('email') ?></span></strong></p>

            <p class="fw-bold fst-italic mt-3">Bên A đồng ý cung cấp dịch vụ đào tạo cho Bên B với những nội dung cụ thể như sau:</p>
            
            <p class="fw-bold mb-1">Điều 1: Thông tin dịch vụ đào tạo</p>
            <div style="padding-left: 10px;">
                <p class="mb-1">1. Nội dung của chương trình đào tạo: Bên A đảm nhận việc giảng dạy chương trình <strong><?= $getContent('training_program') ?></strong> cho bên B đầy đủ 4 kỹ năng Nghe - Nói - Đọc - Viết.</p>
                <p class="mb-1">2. Hình thức đào tạo: Tập trung hoặc không tập trung (offline hoặc online).</p>
                <p class="mb-1">3. Thời gian đào tạo: tối thiểu <strong><?= $getContent('total_sessions') ?></strong> buổi học.</p>
                <p class="mb-1">4. Kết quả sau khóa đào tạo: Học viên đạt trình độ IELTS từ <strong><?= $getContent('study_goal', $getValue('study_goal')) ?></strong> trở lên.</p>
            </div>

            <p class="fw-bold mb-1 mt-2">Điều 2: Tổng giá trị hợp đồng (phí đào tạo) và phương thức thanh toán</p>
            <div style="padding-left: 10px;">
                <p class="mb-1">1. Tổng giá trị hợp đồng: <strong><?= $getContent('contract_value') ?></strong> VNĐ, (Bằng chữ: <strong><?= $getContent('contract_value_words', '...') ?></strong>).</p>
                <p class="mb-1">2. Phương thức và thời gian thanh toán: Khách hàng thanh toán 02 (hai) lần:</p>
                <p class="mb-1 ms-3">Khách hàng thanh toán lần 01: <strong><?= $getContent('payment_1_amount') ?></strong> VNĐ, (Bằng chữ: <strong><?= $getContent('payment_1_words') ?></strong>) và kí hợp đồng vào ngày <strong><?= $getContent('payment_1_date') ?></strong></p>
                <p class="mb-1 ms-3">Khách hàng thanh toán lần 02: <strong><?= $getContent('payment_2_amount') ?></strong> VNĐ, (Bằng chữ: <strong><?= $getContent('payment_2_words') ?></strong>) vào ngày <strong><?= $getContent('payment_2_date') ?></strong></p>
                <p class="mb-1">3. Phí đào tạo nêu trên được thanh toán bằng tiền mặt hoặc được chuyển khoản vào tài khoản của Bên A tuỳ theo tình hình thực tế của Bên B.</p>
                <p class="mb-1">4. Đồng tiền thanh toán: Tiền đồng Việt Nam (VNĐ).</p>
                <p class="mb-1">5. Học phí không bao gồm lệ phí thi theo quy định của Hội Đồng Quốc Tế.</p>
            </div>

            <p class="fw-bold mb-1 mt-2">Điều 3: Chính sách chuyển nhượng, bảo lưu, hoàn học phí</p>
            <div style="padding-left: 10px;">
                <p class="fw-bold mb-1">1. Chuyển nhượng học phí:</p>
                <p class="mb-1">Bên B được quyền chuyển nhượng học phí đã thanh toán cho bên A cho một học viên khác theo quy định như sau: Chuyển nhượng toàn bộ giá trị học phí còn lại của hợp đồng này cho học viên khác (với điều kiện khóa học còn tối thiểu 80% giá trị hợp đồng). Đồng thời, khi chuyển nhượng học phí, bên A sẽ thu một khoản phí cố định để chuyển nhượng cho học viên khác là 500.000 VNĐ (Bằng chữ: Năm trăm nghìn đồng chẵn).</p>
                <p class="mb-2">Mỗi học viên chỉ được chuyển đổi học phí 01 lần cho học viên khác.</p>

                <p class="fw-bold mb-1">2. Chính sách bảo lưu học phí:</p>
                <p class="mb-1">Bên B được quyền bảo lưu số học phí còn lại để giãn, hoãn khóa học với các quy định sau:</p>
                <p class="mb-1">a) Bên B hoặc đại diện bên B phải đến địa chỉ của bên A để làm thủ tục bảo lưu học phí. Học viên chỉ được bảo lưu học phí vì lý do không đảm bảo sức khỏe để học tập (có hồ sơ bệnh án, kết luận khám bệnh của Bệnh viện); vì có lý do công tác đột xuất (có quyết định hoặc lịch trình công tác của cơ quan có thẩm quyền hoặc quyết định của tổ chức nơi bên B học tập, công tác) hoặc do thay đổi lịch học của Nhà trường nơi học viên đang học tập (có xác nhận của Nhà trường).</p>
                <p class="mb-1">b) Thời hạn bảo lưu tối đa là 03 (ba) tháng. Sau thời hạn trên nếu bên B không liên hệ lại cho bên A để tiếp tục học, bên A sẽ hủy hiệu lực bảo lưu học phí và lập biên bản miễn trừ trách nhiệm đảm bảo đầu ra của khóa học. Biên bản miễn trừ trách nhiệm sẽ được lập sau 03 (ba) ngày kể từ thời điểm bên A thông báo cho bên B về việc hết thời hạn bảo lưu.</p>
                <p class="mb-1">c) Bên B được bảo lưu học phí trong thời hạn 03 (ba) tháng. Sau khi thời hạn bảo lưu kết thúc, bên B cần tham gia bài kiểm tra năng lực để được xếp lớp học phù hợp với trình độ tại thời điểm đó. Bên B chỉ được bảo lưu học phí 01 lần duy nhất cho mỗi khóa học. Phí bảo lưu là 300.000 đồng (Ba trăm nghìn đồng/lần).</p>
                <p class="mb-2">d) Bên A chỉ bảo lưu số tiền học phí còn lại, không bảo lưu số giờ học còn lại, trong trường hợp bên A thay đổi chính sách học phí, bên B phải đóng thêm phần học phí chênh lệch (nếu có) khi tiếp tục tham gia lại khóa học.</p>

                <p class="fw-bold mb-1">3. Chính sách hoàn trả học phí:</p>
                <p class="mb-1">Bên A hoàn trả lại học phí cho bên B trong các trường hợp sau: Bên B gặp trường hợp bất khả kháng như không đảm bảo sức khỏe để học tập (có hồ sơ bệnh án, kết luận khám bệnh của Bệnh viện) hoặc xảy ra thiên tai khiến bên A không thể tiếp tục tổ chức chương trình đào tạo đã thỏa thuận với bên B trong tối thiểu 03 (ba) tháng.</p>
                <p class="mb-1">Trong vòng 01 (một) tháng kể từ ngày có quyết định thanh lý hợp đồng, bên A có trách nhiệm hoàn trả 70% số tiền học phí còn lại tương ứng với số buổi bên B chưa học theo giá trị hợp đồng, sau khi đã khấu trừ 30% các chi phí cố định.</p>
                <p class="mb-2">Bên A không hoàn trả học phí cho bên B trong các trường hợp khác ngoài những trường hợp bất khả kháng như đã nêu tại khoản 3, Điều 3.</p>
            </div>

            <p class="fw-bold mb-1 mt-2">Điều 4: Quyền hạn và trách nhiệm của hai bên</p>
            <div style="padding-left: 10px;">
                <p class="fw-bold mb-1">1. Quyền và nghĩa vụ của Bên A:</p>
                <p class="mb-1">a) Đảm bảo chất lượng đội ngũ giảng viên với chuyên môn cao và giàu kinh nghiệm, đạt tiêu chuẩn sư phạm phù hợp với từng khóa học để tham gia giảng dạy và thực hiện đúng thời khóa biểu giảng dạy mà hai bên đã thống nhất.</p>
                <p class="mb-1">b) Cung cấp đầy đủ các học liệu, giáo trình, thông tin cần thiết cho học viên tham gia khóa học.</p>
                <p class="mb-1">c) Đảm bảo thực hiện đúng chương trình giảng dạy khóa học bên A đã cung cấp cho bên B.</p>
                <p class="mb-1">d) Thường xuyên đánh giá và thông báo kết quả học tập của học viên cho bên B sau mỗi tháng hoặc mỗi chương trình kiểm tra.</p>
                <p class="mb-1">e) Bổ trợ kiến thức cho bên B do bên B vắng mặt vì những lý do bất khả kháng mà đã được sự đồng thuận từ bộ phận quản lý học viên của bên A trong thời gian học hoặc trong thời gian đợi lớp mới dài hơn dự kiến dưới hình thức phù hợp.</p>
                <p class="mb-1">f) Tổ chức đăng ký thi chứng chỉ tiếng Anh quốc tế theo lịch của Hội đồng Anh (BC) hoặc IDP cho các học viên chậm nhất sau 15 ngày kể từ ngày kết thúc khóa học. Thời gian và địa điểm thi sẽ được hội đồng thi thông báo cụ thể cho các học viên. Lệ phí thi tại các Hội đồng thi là 4.664.000 VNĐ (Bốn triệu sáu trăm sáu mươi tư nghìn đồng), trong trường hợp lệ phí thi thay đổi vào thời điểm bên B đăng kí thi thì bên A có nghĩa vụ thông báo và điều chỉnh lệ phí thi cho bên B.</p>
                <p class="mb-1">g) Bên A cam kết đào tạo cho bên B có đủ kiến thức, kỹ năng, trình độ cho bên B khi đi thi sẽ đạt số điểm thi là: từ <strong><?= $getContent('study_goal', $getValue('study_goal')) ?></strong> IELTS cho học viên của bên B, kết quả thi sẽ có sau kỳ thi từ 3-5 ngày theo quy định của Hội đồng thi quốc tế.</p>
            </div>
            
            <table style="width: 100%; border: none; margin-top: 50px;">
                <tr>
                    <td style="width: 50%; border: none; text-align: center; vertical-align: top;">
                        <p class="fw-bold mb-5">ĐẠI DIỆN BÊN B</p>
                    </td>
                    <td style="width: 50%; border: none; text-align: center; vertical-align: top;">
                        <p class="fw-bold mb-5">ĐẠI DIỆN BÊN A</p>
                    </td>
                </tr>
            </table>
        </div>

    <?php elseif ($contract['type'] === 'labor'): ?>
        <!-- HỢP ĐỒNG LAO ĐỘNG -->
        <table style="width: 100%; border: none; margin-bottom: 20px;">
            <tr>
                <td style="width: 45%; border: none; text-align: center; vertical-align: top;">
                    <h5 class="fw-bold mb-1" style="font-size: 14px;">CÔNG TY CỔ PHẦN GIÁO DỤC IELTS LOGIN</h5>
                    <p>--- o0o ---</p>
                </td>
                <td style="width: 55%; border: none; text-align: center; vertical-align: top;">
                    <h5 class="fw-bold mb-1" style="font-size: 14px;">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</h5>
                    <p class="fw-bold mb-1">Độc lập - Tự do - Hạnh phúc</p>
                    <p>--- o0o ---</p>
                </td>
            </tr>
        </table>
        
        <div class="text-center mb-4">
            <h2 class="fw-bolder" style="font-size: 20px;">HỢP ĐỒNG LAO ĐỘNG</h2>
        </div>

        <div style="font-size: 14px; line-height: 1.6; text-align: justify;">
            <p class="mb-1">Chúng tôi, một bên là Ông/Bà: <strong>NGUYỄN DUY HIẾU</strong></p>
            <p class="mb-1">Chức vụ: <strong>Giám đốc</strong></p>
            <p class="mb-1">Đại diện cho: <strong>CÔNG TY CỔ PHẦN GIÁO DỤC IELTS LOGIN</strong></p>
            
            <p class="mt-3 mb-1">Và một bên là Ông/Bà: <strong><?= $getValue('full_name') ?></strong></p>
            <p class="mb-1">Sinh ngày: <strong><?= !empty($user['birth_date']) ? date('d/m/Y', strtotime($user['birth_date'])) : '..........' ?></strong></p>
            <p class="mb-1">Địa chỉ thường trú: <strong><?= $getValue('address') ?></strong></p>
            <p class="mb-1">Số CCCD: <strong><?= $getValue('identity_card') ?></strong></p>
            
            <p class="mt-3">Thỏa thuận ký kết hợp đồng lao động và cam kết làm đúng những điều khoản sau đây:</p>
            
            <p class="fw-bold mb-1 mt-2">ĐIỀU 1: THỜI HẠN VÀ CÔNG VIỆC HỢP ĐỒNG</p>
            <div style="padding-left: 10px;">
                <p class="mb-1">- Loại hợp đồng lao động: <strong><?= $getContent('labor_type') ?></strong></p>
                <p class="mb-1">- Chức danh chuyên môn: <strong><?= $getContent('professional_title') ?></strong></p>
                <p class="mb-1">- Địa điểm làm việc: <strong>Tại văn phòng hoặc các chi nhánh của công ty</strong></p>
                <p class="mb-1">- Chức vụ: <strong><?= $getContent('job_position') ?></strong></p>
                <p class="mb-1">- Trách nhiệm và bộ phận công tác: <strong><?= $getContent('responsibilities') ?></strong></p>
            </div>

            <p class="fw-bold mb-1 mt-2">ĐIỀU 2: CHẾ ĐỘ LÀM VIỆC</p>
            <div style="padding-left: 10px;">
                <p class="mb-1">- Thời giờ làm việc: <strong><?= $getContent('working_hours') ?></strong></p>
                <p class="mb-1">- Được cấp phát những dụng cụ làm việc gồm: Theo quy định của công ty</p>
            </div>
            
            <p class="fw-bold mb-1 mt-2">ĐIỀU 3: QUYỀN LỢI VÀ NGHĨA VỤ CỦA NGƯỜI LAO ĐỘNG</p>
            <div style="padding-left: 10px;">
                <p class="mb-1">1. Nghĩa vụ:</p>
                <p class="mb-1">- Hoàn thành công việc đã cam kết trong hợp đồng lao động.</p>
                <p class="mb-1">- Chấp hành lệnh điều hành công tác của Công ty.</p>
                <p class="mb-1">- Nộp đầy đủ các loại giấy tờ cá nhân đúng theo quy định khi vào làm việc.</p>
                <p class="mb-1">- Bồi thường vi phạm và vật chất: Nếu người lao động có vi phạm gây thiệt hại đến tài sản của công ty hoặc tại nơi làm việc bị xử lý kỷ luật, người lao động còn phải bồi hoàn vật chất theo giá trị hiện hành cho những tài sản bị thiệt hại.</p>
                <p class="mb-1">- Báo trước tối thiểu 1 tháng trước khi xin nghỉ việc hoặc nghỉ dài ngày trên 1 tuần. Người lao động có trách nhiệm bàn giao công việc, tài liệu, thiết bị... theo phân công của Công ty.</p>
                <p class="mb-1">- Có trách nhiệm bảo mật thông tin, công nghệ lưu hành nội bộ trong Trung Tâm.</p>
            </div>

            <p class="fw-bold mb-1 mt-2">ĐIỀU 4: NGHĨA VỤ VÀ QUYỀN LỢI CỦA NGƯỜI SỬ DỤNG LAO ĐỘNG</p>
            <div style="padding-left: 10px;">
                <p class="mb-1">1. Nghĩa vụ:</p>
                <p class="mb-1">- Bảo đảm việc làm và thực hiện đầy đủ những điều đã cam kết trong hợp đồng lao động.</p>
                <p class="mb-1">- Thanh toán đầy đủ, đúng thời hạn các chế độ và quyền lợi cho người lao động theo hợp đồng lao động.</p>
                <p class="mb-1 mt-2">2. Quyền hạn:</p>
                <p class="mb-1">- Điều hành người lao động hoàn thành công việc theo hợp đồng (bao gồm việc bố trí, điều chuyển, tạm ngừng việc,...)</p>
                <p class="mb-1">- Tạm hoãn, chấm dứt hợp đồng lao động, kỷ luật đối với những vi phạm của người lao động theo quy định của pháp luật hiện hành và nội quy lao động của công ty.</p>
                <p class="mb-1">- Người sử dụng lao động có toàn quyền sở hữu và quản lý tất cả những hình ảnh, sản phẩm, tài liệu của Người lao động được tạo ra trong quá trình công tác.</p>
                <p class="mb-1">- Người sử dụng lao động có quyền từ chối chi trả các chế độ và quyền lợi của tháng cuối nếu Người lao động không thực hiện đầy đủ nghĩa vụ được quy định ở Điều 3.</p>
            </div>

            <p class="fw-bold mb-1 mt-2">ĐIỀU 5: ĐIỀU KHOẢN THI HÀNH</p>
            <div style="padding-left: 10px;">
                <p class="mb-1">- Hợp đồng lao động làm thành 2 bản có giá trị ngang nhau, mỗi bên giữ một bản và có hiệu lực từ ngày: <strong><?= $getContent('effective_date') ?></strong></p>
                <p class="mb-1">- Khi 2 bên ký kết phụ lục hợp đồng lao động, thì nội dung của phụ lục hợp đồng lao động cũng có giá trị như các nội dung của bản hợp đồng lao động này.</p>
            </div>
            <p class="mb-1 mt-2">Hợp đồng lao động này làm tại CÔNG TY CỔ PHẦN GIÁO DỤC IELTS LOGIN, ngày <strong><?= $getContent('signing_date') ?></strong></p>
        </div>
        
        <table style="width: 100%; border: none; margin-top: 50px;">
            <tr>
                <td style="width: 50%; border: none; text-align: center; vertical-align: top;">
                    <p class="fw-bold mb-1">NGƯỜI LAO ĐỘNG</p>
                    <p class="mb-5">(Tôi đã đọc, hiểu và đồng ý ký vào hợp đồng này)</p>
                    <p><em>(Ký và ghi rõ họ tên)</em></p>
                </td>
                <td style="width: 50%; border: none; text-align: center; vertical-align: top;">
                    <p class="fw-bold mb-5">NGƯỜI SỬ DỤNG LAO ĐỘNG<br>GIÁM ĐỐC</p>
                </td>
            </tr>
        </table>
    <?php endif; ?>

</div>
