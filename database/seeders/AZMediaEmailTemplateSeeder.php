<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class AZMediaEmailTemplateSeeder extends Seeder
{
    public function run()
    {
        $templates = [
            [
                'code' => 'applied_received',
                'title' => 'Xác nhận tiếp nhận hồ sơ ứng tuyển',
                'subject' => '[AZ Media] Xác nhận tiếp nhận hồ sơ ứng tuyển - {candidate_name} - Mã HS: {application_code}',
                'body_html' => '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:20px;border:1px solid #e2e8f0;border-radius:12px;background:#ffffff;">
                    <div style="text-align:center;padding-bottom:20px;border-bottom:2px solid #ea580c;">
                        <h2 style="color:#ea580c;margin:0;">CÔNG TY TNHH ĐẦU TƯ PHÁT TRIỂN DOANH NGHIỆP AZ HOMES</h2>
                        <h3 style="color:#1e293b;margin:5px 0 0 0;">CHI NHÁNH AZ MEDIA ĐÀ NẴNG</h3>
                        <p style="color:#64748b;font-size:13px;margin:4px 0 0 0;">Định hình tư duy – Chinh phục thị trường số</p>
                    </div>
                    <div style="padding:20px 0;">
                        <p>Kính gửi bạn <strong>{candidate_name}</strong>,</p>
                        <p>Bộ phận Tuyển dụng AZ Media xin chân thành cảm ơn bạn đã quan tâm và nộp hồ sơ ứng tuyển vị trí: <span style="color:#ea580c;font-weight:bold;">{position_title}</span>.</p>
                        <div style="background:#fff7ed;padding:15px;border-left:4px solid #ea580c;border-radius:6px;margin:15px 0;">
                            <p style="margin:0;font-size:14px;color:#9a3412;"><strong>MÃ TRA CỨU HỒ SƠ:</strong> <span style="font-size:18px;letter-spacing:1px;font-weight:bold;color:#c2410c;">{application_code}</span></p>
                            <p style="margin:5px 0 0 0;font-size:13px;color:#64748b;">Bạn có thể dùng mã này hoặc email để tra cứu tiến độ ứng tuyển trực tuyến tại Candidate Portal bất kỳ lúc nào.</p>
                        </div>
                        <p>Quy trình sàng lọc hồ sơ sẽ diễn ra trong vòng 2 - 3 ngày làm việc. Nếu hồ sơ phù hợp, chúng tôi sẽ gửi đường dẫn bài kiểm tra chuyên môn (Online Test) và lịch phỏng vấn tiếp theo.</p>
                        <p>Chúc bạn có một kỳ thực tập bổ ích và phát triển vượt bậc cùng AZ Media!</p>
                    </div>
                    <div style="border-top:1px solid #e2e8f0;padding-top:15px;font-size:12px;color:#64748b;line-height:1.6;">
                        <p style="margin:0;"><strong>Văn phòng Chi nhánh Đà Nẵng:</strong> 84 Nguyễn Hữu Dật, P. Hòa Cường, TP. Đà Nẵng</p>
                        <p style="margin:0;"><strong>Hotline tuyển dụng:</strong> 0968825068 | <strong>Email:</strong> hr@azmedia.com.vn</p>
                        <p style="margin:0;"><strong>Website:</strong> https://azmedia.com.vn</p>
                    </div>
                </div>',
            ],
            [
                'code' => 'test_invitation',
                'title' => 'Thư mời làm bài kiểm tra năng lực trực tuyến',
                'subject' => '[AZHR] 📝 Thông báo Duyệt CV & Thư mời làm bài Test Online - {candidate_name}',
                'body_html' => '<div style="font-family: \'Segoe UI\', Arial, sans-serif; color: #1e293b; line-height: 1.7; max-width: 600px; margin: auto; padding: 22px; border: 1px solid #e2e8f0; border-radius: 16px; background: #ffffff;">
                    <div style="text-align: center; padding-bottom: 16px; border-bottom: 2px solid #ea580c;">
                        <h2 style="color: #ea580c; margin: 0; font-size: 20px;">CHI NHÁNH AZ MEDIA ĐÀ NẴNG</h2>
                        <h3 style="color: #1e293b; margin: 4px 0 0 0; font-size: 15px;">THÔNG BÁO DUYỆT HỒ SƠ & MỜI LÀM BÀI TEST ONLINE</h3>
                    </div>

                    <div style="padding: 20px 0;">
                        <p style="font-size: 15px; margin-bottom: 12px;">Xin chào <strong style="color: #ea580c;">{candidate_name}</strong>,</p>

                        <p style="margin-bottom: 14px;">
                            Chúc mừng bạn! Hồ sơ ứng tuyển vị trí <strong>{position_title}</strong> của bạn đã được hệ thống <strong>TỰ ĐỘNG XÉT DUYỆT CV THÀNH CÔNG</strong>.
                        </p>

                        <div style="background: #fff7ed; border-left: 4px solid #ea580c; border-radius: 8px; padding: 14px 18px; margin: 16px 0;">
                            <p style="margin: 0; font-size: 13px; color: #9a3412;"><strong>MÃ TRA CỨU HỒ SƠ:</strong> <span style="font-size: 17px; font-weight: 800; color: #c2410c; letter-spacing: 1px;">{application_code}</span></p>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">Bạn có thể tra cứu tiến trình tại: <a href="{track_url}" style="color: #ea580c; font-weight: bold;">Tra cứu tiến độ hồ sơ</a></p>
                        </div>

                        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 18px; margin: 18px 0;">
                            <div style="font-weight: 700; color: #1e40af; font-size: 14px; margin-bottom: 8px;">📝 THÔNG TIN BÀI ĐÁNH GIÁ NĂNG LỰC TOÀN DIỆN:</div>
                            <ul style="margin: 0; padding-left: 18px; line-height: 1.9; font-size: 13px; color: #1e3a8a;">
                                <li><strong>Phần 1:</strong> Trắc nghiệm nhận diện tính cách NLP (V-A-K-Ad)</li>
                                <li><strong>Phần 2:</strong> Đánh giá cân bằng cuộc sống "Wheel of Life" (Bánh xe cuộc đời)</li>
                                <li><strong>Phần 3:</strong> Khảo sát hoài bão, động cơ & kế hoạch phát triển cá nhân</li>
                                <li><strong>Phần 4:</strong> Trắc nghiệm kiến thức chuyên môn & văn hóa doanh nghiệp</li>
                                <li><strong>Thời gian:</strong> Tự do, không giới hạn thời gian làm bài</li>
                            </ul>
                        </div>

                        <div style="text-align: center; margin: 24px 0;">
                            <a href="{test_link}" style="background: linear-gradient(135deg, #ea580c 0%, #f97316 100%); color: #ffffff; padding: 14px 36px; border-radius: 12px; text-decoration: none; font-weight: 800; font-size: 15px; display: inline-block; box-shadow: 0 4px 14px rgba(234,88,12,0.35);">
                                🚀 BẮT ĐẦU LÀM BÀI TEST NGAY
                            </a>
                        </div>

                        <!-- Khối tham gia nhóm Zalo Ứng tuyển -->
                        <div style="background: #f0fdf4; border: 2px solid #86efac; border-radius: 14px; padding: 18px 20px; margin: 24px 0;">
                            <div style="font-weight: 800; color: #15803d; font-size: 15px; margin-bottom: 8px;">
                                💬 THAM GIA NHÓM ZALO: NHÓM AZ HR - ỨNG TUYỂN
                            </div>
                            <p style="margin: 0 0 12px 0; font-size: 13px; color: #166534; line-height: 1.6;">
                                Mời bạn tham gia nhóm Zalo tuyển dụng để <strong>tham khảo tài liệu hướng dẫn làm bài test, được giải đáp thắc mắc trực tiếp từ Mentor</strong> và <strong>nhận các thông báo tuyển dụng / lịch phỏng vấn nhanh nhất</strong>:
                            </p>
                            <div style="text-align: center; margin: 14px 0;">
                                <a href="https://zalo.me/g/fcypks402" target="_blank" style="display: inline-block; background: #0068ff; color: #ffffff; padding: 12px 28px; text-decoration: none; border-radius: 10px; font-weight: 800; font-size: 14px; box-shadow: 0 4px 12px rgba(0,104,255,0.3);">
                                    📲 THAM GIA NHÓM ZALO ỨNG TUYỂN (BẤM VÀO ĐÂY)
                                </a>
                            </div>
                            <p style="margin: 6px 0 0 0; font-size: 12px; color: #15803d; text-align: center;">
                                Đường dẫn tham gia: <a href="https://zalo.me/g/fcypks402" style="color: #0068ff; font-weight: 700;">https://zalo.me/g/fcypks402</a>
                            </p>
                        </div>

                        <p style="font-size: 12px; color: #64748b; font-style: italic; text-align: center;">
                            * Đường link làm bài test cá nhân hóa: <a href="{test_link}" style="color: #ea580c;">{test_link}</a>
                        </p>
                    </div>

                    <div style="border-top: 1px solid #e2e8f0; padding-top: 15px; font-size: 12px; color: #64748b; line-height: 1.6;">
                        <p style="margin: 0;"><strong>Ban Tuyển Dụng & Đào Tạo AZHR - AZ Media Đà Nẵng</strong></p>
                        <p style="margin: 0;">Địa chỉ: 84 Nguyễn Hữu Dật, P. Hòa Cường, Q. Hải Châu, TP. Đà Nẵng | Hotline: 0968.825.068</p>
                    </div>
                </div>',
            ],
            [
                'code' => 'interview_invitation',
                'title' => 'Thư mời phỏng vấn trực tiếp / Online',
                'subject' => '[AZ Media] Thư mời tham gia Phỏng vấn Thực tập sinh - {candidate_name}',
                'body_html' => '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:20px;border:1px solid #e2e8f0;border-radius:12px;background:#ffffff;">
                    <div style="text-align:center;padding-bottom:20px;border-bottom:2px solid #ea580c;">
                        <h2 style="color:#ea580c;margin:0;">CHI NHÁNH AZ MEDIA ĐÀ NẴNG</h2>
                        <h3 style="color:#1e293b;margin:5px 0 0 0;">THƯ MỜI PHỎNG VẤN THỰC TẬP SINH</h3>
                    </div>
                    <div style="padding:20px 0;">
                        <p>Chào bạn <strong>{candidate_name}</strong>,</p>
                        <p>Chúc mừng bạn đã hoàn thành xuất sắc vòng kiểm tra năng lực! Ban chuyên môn và bộ phận HR AZ Media trân trọng mời bạn tham dự buổi phỏng vấn trao đổi chi tiết về lộ trình thực tập.</p>
                        <div style="background:#f8fafc;padding:18px;border:1px solid #cbd5e1;border-radius:8px;margin:20px 0;">
                            <p style="margin:6px 0;">📅 <strong>Thời gian:</strong> <span style="color:#ea580c;font-weight:bold;">{interview_time}</span></p>
                            <p style="margin:6px 0;">📍 <strong>Hình thức / Địa điểm:</strong> {interview_location}</p>
                            <p style="margin:6px 0;">💻 <strong>Đường dẫn Online (nếu có):</strong> <a href="{interview_link}" style="color:#2563eb;word-break:break-all;">{interview_link}</a></p>
                            <p style="margin:6px 0;">👨‍🏫 <strong>Người phỏng vấn (Interviewer):</strong> Lê Đình Quang & Ban Tuyển dụng HR</p>
                        </div>
                        <p>Vui lòng phản hồi email này để xác nhận sự có mặt của bạn trước 24 giờ. Rất mong được gặp bạn!</p>
                    </div>
                    <div style="border-top:1px solid #e2e8f0;padding-top:15px;font-size:12px;color:#64748b;">
                        <p style="margin:0;">AZ Media - 84 Nguyễn Hữu Dật, P. Hòa Cường, Q. Hải Châu, TP. Đà Nẵng | Hotline: 0968825068</p>
                    </div>
                </div>',
            ],
            [
                'code' => 'offer_congrats',
                'title' => 'Thư chúc mừng trúng tuyển thực tập (Offer Letter)',
                'subject' => '[AZ Media] Chúc mừng bạn trúng tuyển kỳ Thực tập sinh - {candidate_name}',
                'body_html' => '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:20px;border:1px solid #e2e8f0;border-radius:12px;background:#ffffff;">
                    <div style="text-align:center;padding-bottom:20px;border-bottom:2px solid #16a34a;">
                        <h2 style="color:#16a34a;margin:0;">CHÚC MỪNG GIA NHẬP AZ MEDIA! 🎉</h2>
                        <h3 style="color:#1e293b;margin:5px 0 0 0;">THƯ MỜI TIẾP NHẬN THỰC TẬP SINH CHÍNH THỨC</h3>
                    </div>
                    <div style="padding:20px 0;">
                        <p>Thân gửi bạn <strong>{candidate_name}</strong>,</p>
                        <p>Sau các vòng đánh giá chuyên môn và phỏng vấn, Hội đồng Đánh giá AZ Media rất ấn tượng với thái độ, tư duy và năng lực của bạn. Chúng tôi trân trọng gửi lời mời bạn chính thức gia nhập chương trình Thực tập sinh tài năng tại AZ Media!</p>
                        <div style="background:#f0fdf4;padding:18px;border-left:4px solid #16a34a;border-radius:8px;margin:20px 0;">
                            <p style="margin:6px 0;">🎯 <strong>Vị trí tiếp nhận:</strong> <span style="font-weight:bold;color:#15803d;">{position_title}</span></p>
                            <p style="margin:6px 0;">🏢 <strong>Địa điểm làm việc:</strong> 84 Nguyễn Hữu Dật, P. Hòa Cường, Q. Hải Châu, TP. Đà Nẵng</p>
                            <p style="margin:6px 0;">💰 <strong>Mức hỗ trợ phụ cấp:</strong> Theo chính sách và cam kết đánh giá định kỳ</p>
                            <p style="margin:6px 0;">👨‍🏫 <strong>Mentor đồng hành:</strong> Lê Đình Quang & Đội ngũ Kỹ thuật</p>
                            <p style="margin:6px 0;">📜 <strong>Quyền lợi:</strong> Đóng dấu mộc tròn doanh nghiệp xác nhận báo cáo thực tập, đào tạo 1-1, cơ hội trở thành nhân viên chính thức.</p>
                        </div>
                        <p>Chào mừng bạn đến với môi trường <em>"Thầy giỏi - Bạn tốt - Sách hay"</em> và cùng chúng tôi chinh phục mục tiêu từ &quot;nhỏ bé thành khổng lồ&quot;!</p>
                    </div>
                    <div style="border-top:1px solid #e2e8f0;padding-top:15px;font-size:12px;color:#64748b;">
                        <p style="margin:0;">Tổng Giám Đốc: Lê Đình Quang | Chi nhánh AZ Media Đà Nẵng</p>
                    </div>
                </div>',
            ],
            [
                'code' => 'thank_you_rejection',
                'title' => 'Thư cảm ơn và lưu trữ hồ sơ',
                'subject' => '[AZ Media] Thư cảm ơn bạn đã quan tâm ứng tuyển - {candidate_name}',
                'body_html' => '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:20px;border:1px solid #e2e8f0;border-radius:12px;background:#ffffff;">
                    <div style="text-align:center;padding-bottom:20px;border-bottom:2px solid #64748b;">
                        <h2 style="color:#ea580c;margin:0;">CHI NHÁNH AZ MEDIA ĐÀ NẴNG</h2>
                        <h3 style="color:#1e293b;margin:5px 0 0 0;">THƯ CẢM ƠN ỨNG VIÊN</h3>
                    </div>
                    <div style="padding:20px 0;">
                        <p>Thân gửi bạn <strong>{candidate_name}</strong>,</p>
                        <p>Bộ phận Tuyển dụng AZ Media xin chân thành cảm ơn bạn đã dành thời gian tham gia ứng tuyển và phỏng vấn vị trí: <strong>{position_title}</strong>.</p>
                        <p>Mặc dù nhận thấy bạn có tinh thần nhiệt huyết và tiềm năng tốt, tuy nhiên ở đợt tiếp nhận thực tập sinh lần này, chúng tôi cần ưu tiên những ứng viên có sự tương thích cao hơn với mục tiêu dự án hiện tại.</p>
                        <p>Chúng tôi đã lưu lại thông tin hồ sơ của bạn trong cơ sở dữ liệu Talent Pool của AZ Media và sẽ chủ động liên hệ khi có cơ hội hoặc dự án mới phù hợp hơn.</p>
                        <p>Chúc bạn luôn giữ vững niềm đam mê và gặt hái nhiều thành công rực rỡ trên con đường sự nghiệp!</p>
                    </div>
                    <div style="border-top:1px solid #e2e8f0;padding-top:15px;font-size:12px;color:#64748b;">
                        <p style="margin:0;">Trân trọng,<br>Bộ phận Nhân sự & Tuyển dụng AZ Media Đà Nẵng</p>
                    </div>
                </div>',
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::firstOrCreate(['code' => $template['code']], $template);
        }
    }
}
