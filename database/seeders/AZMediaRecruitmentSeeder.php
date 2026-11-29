<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\Admin;
use App\Models\InternshipPosition;
use App\Models\Candidate;
use App\Models\Application;
use App\Models\TestQuestion;
use App\Models\CandidateTest;
use App\Models\Evaluation;
use App\Models\EmailLog;

class AZMediaRecruitmentSeeder extends Seeder
{
    public function run()
    {
        // 1. Roles
        $roles = [
            ['name' => 'admin', 'display_name' => 'Quản trị viên Hệ thống', 'description' => 'Toàn quyền quản trị cấu hình, tài khoản và xem báo cáo tổng quan'],
            ['name' => 'hr', 'display_name' => 'Chuyên viên Tuyển dụng (HR)', 'description' => 'Quản lý tin tuyển dụng, lọc hồ sơ, điều phối phỏng vấn, gửi email tự động'],
            ['name' => 'mentor', 'display_name' => 'Cán bộ Chuyên môn (Mentor / Tech Lead)', 'description' => 'Sàng lọc CV kỹ thuật, chấm bài test, phỏng vấn và nhập Scorecard đánh giá'],
            ['name' => 'candidate', 'display_name' => 'Ứng viên / Thực tập sinh', 'description' => 'Nộp hồ sơ, tra cứu tiến độ và làm bài test online'],
        ];

        foreach ($roles as $r) {
            Role::updateOrCreate(['name' => $r['name']], $r);
        }

        // 2. Internal Users (Admins / HR / Mentor)
        $admins = [
            [
                'name' => 'Lê Đình Quang (Tổng Giám Đốc)',
                'email' => 'admin@azmedia.com.vn',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'status' => 'active',
            ],
            [
                'name' => 'Trần Thị Mai Phương (HR Lead)',
                'email' => 'hr@azmedia.com.vn',
                'password' => Hash::make('12345678'),
                'role' => 'hr',
                'status' => 'active',
            ],
            [
                'name' => 'ThS. Đặng Quý Linh (Tech Lead / Mentor)',
                'email' => 'mentor@azmedia.com.vn',
                'password' => Hash::make('12345678'),
                'role' => 'mentor',
                'status' => 'active',
            ]
        ];

        foreach ($admins as $adm) {
            Admin::updateOrCreate(['email' => $adm['email']], $adm);
        }

        // Cập nhật tài khoản admin@gmail.com có sẵn thành admin
        Admin::where('email', 'admin@gmail.com')->update(['role' => 'admin']);

        $mentorUser = Admin::where('email', 'mentor@azmedia.com.vn')->first();
        $hrUser = Admin::where('email', 'hr@azmedia.com.vn')->first();

        // 3. Internship Positions (Vị trí thực tập sinh AZ Media)
        $posRecords = [];
        foreach (InternshipPositionSeeder::samplePositions() as $p) {
            $posRecords[$p['category']] = InternshipPosition::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 4. Test Questions (Ngân hàng câu hỏi trắc nghiệm đánh giá năng lực)
        $questions = [
            // Backend questions
            [
                'position_category' => 'backend',
                'position_id' => $posRecords['backend']->id,
                'question' => 'Trong Laravel, Middleware thường được sử dụng cho mục đích nào sau đây?',
                'option_a' => 'Truy vấn cơ sở dữ liệu và xử lý quan hệ giữa các bảng.',
                'option_b' => 'Lọc và kiểm tra các yêu cầu HTTP (HTTP Requests) trước khi đến Controller.',
                'option_c' => 'Render giao diện HTML và nén file CSS/JS.',
                'option_d' => 'Khởi tạo cấu trúc bảng thông qua cơ chế Migrations.',
                'correct_option' => 'B',
                'explanation' => 'Middleware trong Laravel hoạt động như một tầng trung gian kiểm tra HTTP request (ví dụ: kiểm tra quyền đăng nhập, xác thực token, kiểm tra CSRF) trước khi chuyển request đến controller tương ứng.',
                'difficulty' => 'easy',
                'points' => 10,
            ],
            [
                'position_category' => 'backend',
                'position_id' => $posRecords['backend']->id,
                'question' => 'Sự khác biệt cốt lõi giữa phương thức GET và POST trong giao thức HTTP là gì?',
                'option_a' => 'GET chỉ dùng để gửi mật khẩu, POST dùng để lấy dữ liệu.',
                'option_b' => 'GET truyền tham số qua URL Query String và có tính Idempotent; POST truyền qua Request Body và thường làm thay đổi trạng thái server.',
                'option_c' => 'GET không thể đính kèm dữ liệu, POST chỉ đính kèm file XML.',
                'option_d' => 'GET luôn chạy chậm hơn POST do cơ chế nén dữ liệu gzip.',
                'correct_option' => 'B',
                'explanation' => 'GET truyền dữ liệu hiển thị trên URL, an toàn cho việc tra cứu và có thể cache; POST truyền qua Request Body, an toàn và dùng khi tạo mới hoặc cập nhật dữ liệu.',
                'difficulty' => 'medium',
                'points' => 10,
            ],
            [
                'position_category' => 'backend',
                'position_id' => $posRecords['backend']->id,
                'question' => 'Trong quan hệ Eloquent ORM của Laravel, phương thức nào biểu diễn quan hệ Một - Nhiều (One-to-Many) ở Model cha?',
                'option_a' => 'belongsTo()',
                'option_b' => 'hasMany()',
                'option_c' => 'belongsToMany()',
                'option_d' => 'hasOneThrough()',
                'correct_option' => 'B',
                'explanation' => 'Model cha định nghĩa quan hệ Một - Nhiều tới Model con thông qua phương thức hasMany().',
                'difficulty' => 'easy',
                'points' => 10,
            ],
            [
                'position_category' => 'backend',
                'position_id' => $posRecords['backend']->id,
                'question' => 'Để ngăn chặn lỗ hổng SQL Injection khi viết truy vấn trong PHP/Laravel, giải pháp chuẩn nhất là gì?',
                'option_a' => 'Chỉ sử dụng phương thức mã hóa md5 cho chuỗi SQL.',
                'option_b' => 'Sử dụng Prepared Statements kết hợp Parameter Binding (như PDO / Eloquent Query Builder).',
                'option_c' => 'Nối chuỗi trực tiếp giá trị người dùng vào câu lệnh SQL SELECT.',
                'option_d' => 'Tắt thông báo lỗi trên file php.ini.',
                'correct_option' => 'B',
                'explanation' => 'Prepared Statements với Parameter Binding tách biệt mã lệnh SQL và dữ liệu đầu vào của người dùng, triệt tiêu hoàn toàn nguy cơ SQL Injection.',
                'difficulty' => 'medium',
                'points' => 10,
            ],
            [
                'position_category' => 'backend',
                'position_id' => $posRecords['backend']->id,
                'question' => 'Mã trạng thái HTTP 401 Unauthorized có ý nghĩa gì trong RESTful API?',
                'option_a' => 'Tài nguyên yêu cầu không tồn tại trên hệ thống.',
                'option_b' => 'Máy chủ gặp lỗi nội bộ không thể xử lý yêu cầu.',
                'option_c' => 'Yêu cầu thiếu thông tin xác thực danh tính hợp lệ hoặc token đã hết hạn.',
                'option_d' => 'Yêu cầu đã được xử lý thành công nhưng không có nội dung trả về.',
                'correct_option' => 'C',
                'explanation' => '401 Unauthorized báo hiệu client cần đăng nhập hoặc cung cấp Bearer token xác thực hợp lệ.',
                'difficulty' => 'easy',
                'points' => 10,
            ],

            // Frontend questions
            [
                'position_category' => 'frontend',
                'position_id' => $posRecords['frontend']->id,
                'question' => 'Khái niệm "Virtual DOM" (DOM ảo) trong các thư viện hiện đại như React hay Vue mang lại lợi ích gì?',
                'option_a' => 'Tự động tạo ra cơ sở dữ liệu trên trình duyệt máy khách.',
                'option_b' => 'Giảm thiểu việc thao tác trực tiếp lên Real DOM bằng thuật toán so khớp Diffing, giúp tối ưu hiệu năng render.',
                'option_c' => 'Thay thế hoàn toàn mã JavaScript bằng WebAssembly.',
                'option_d' => 'Mã hóa giao diện ngăn chặn việc xem mã nguồn Inspect Element.',
                'correct_option' => 'B',
                'explanation' => 'Virtual DOM là bản sao bằng JavaScript Object trong bộ nhớ; khi state thay đổi, cơ chế diffing tìm các thay đổi nhỏ nhất rồi mới cập nhật vào Real DOM.',
                'difficulty' => 'medium',
                'points' => 10,
            ],
            [
                'position_category' => 'frontend',
                'position_id' => $posRecords['frontend']->id,
                'question' => 'Trong thiết kế Responsive Web theo chuẩn Mobile-First, nguyên tắc cơ bản nhất là gì?',
                'option_a' => 'Thiết kế cho màn hình Desktop độ phân giải 4K trước, sau đó dùng JavaScript ẩn bớt phần tử trên điện thoại.',
                'option_b' => 'Viết CSS cho màn hình điện thoại di động trước với @media (min-width: ...), sau đó mở rộng dần cho Tablet và Desktop.',
                'option_c' => 'Xây dựng 2 website hoàn toàn độc lập với 2 tên miền khác nhau.',
                'option_d' => 'Không sử dụng thẻ meta viewport.',
                'correct_option' => 'B',
                'explanation' => 'Mobile-First ưu tiên viết CSS mặc định cho màn hình nhỏ, sau đó dùng các media query min-width để mở rộng hiển thị cho các màn hình lớn hơn.',
                'difficulty' => 'easy',
                'points' => 10,
            ],
            [
                'position_category' => 'frontend',
                'position_id' => $posRecords['frontend']->id,
                'question' => 'Trong JavaScript ES6, điểm khác nhau cơ bản giữa từ khóa "const" và "let" là gì?',
                'option_a' => 'const có phạm vi function, còn let có phạm vi global.',
                'option_b' => 'const không cho phép gán lại giá trị cho biến đã khai báo, trong khi let cho phép gán lại giá trị.',
                'option_c' => 'const chỉ dùng cho kiểu chuỗi string, let chỉ dùng cho số integer.',
                'option_d' => 'Cả hai hoàn toàn giống nhau không có điểm khác biệt.',
                'correct_option' => 'B',
                'explanation' => 'Biến khai báo bằng const là hằng số không thể gán lại giá trị (reassign), trong khi let cho phép gán lại giá trị mới trong block scope.',
                'difficulty' => 'easy',
                'points' => 10,
            ],

            // General / Company Culture questions (Giá trị AZ Media từ file bên trái)
            [
                'position_category' => 'general',
                'position_id' => null,
                'question' => 'Slogan chính thức của công ty AZ Media là gì?',
                'option_a' => 'Đổi mới sáng tạo - Vươn tầm quốc tế',
                'option_b' => 'Định hình tư duy – Chinh phục thị trường số',
                'option_c' => 'Chất lượng là danh dự - Vững bước tương lai',
                'option_d' => 'Giải pháp chuyển đổi số toàn diện cho doanh nghiệp',
                'correct_option' => 'B',
                'explanation' => 'Slogan chính thức của AZ Media là: "Định hình tư duy – Chinh phục thị trường số" (được quy định trong hồ sơ công ty và báo cáo thực tập).',
                'difficulty' => 'easy',
                'points' => 10,
            ],
            [
                'position_category' => 'general',
                'position_id' => null,
                'question' => 'Ý nghĩa chữ "A" trong tên thương hiệu AZ Media đại diện cho giá trị cốt lõi nào?',
                'option_a' => 'Action (Hành động): "Học lý thuyết để nắm rõ bản chất, hành động để thành công"',
                'option_b' => 'Advance (Tiến bộ): Không ngừng nâng cấp kỹ thuật mới',
                'option_c' => 'Ambition (Khát vọng): Trở thành tập đoàn số một miền Trung',
                'option_d' => 'Accuracy (Chính xác): Thực hiện các chỉ số đo lường chính xác',
                'correct_option' => 'A',
                'explanation' => 'Chữ A (Action) đại diện cho Hành động với tôn chỉ: "Học lý thuyết để nắm rõ bản chất, hành động để thành công".',
                'difficulty' => 'easy',
                'points' => 10,
            ],
            [
                'position_category' => 'general',
                'position_id' => null,
                'question' => 'Văn hóa môi trường làm việc tại AZ Media được xây dựng trên triết lý cốt lõi nào sau đây?',
                'option_a' => 'Làm việc 24/7 - Không ngừng nghỉ',
                'option_b' => 'Thầy giỏi - Bạn tốt - Sách hay',
                'option_c' => 'Cạnh tranh nội bộ - Đào thải liên tục',
                'option_d' => 'Tự do hoàn toàn - Không cần báo cáo',
                'correct_option' => 'B',
                'explanation' => 'Nhận thức được tầm quan trọng của 3 yếu tố quyết định sự phát triển của một con người, AZ Media xây dựng môi trường trên nền tảng "Thầy giỏi - Bạn tốt - Sách hay".',
                'difficulty' => 'easy',
                'points' => 10,
            ],
            // 4 câu hỏi Báo cáo thu hoạch NLP - DISC - MBTI - Nhân số học
            [
                'position_category' => 'general',
                'position_id' => null,
                'question' => 'Trong phương pháp đánh giá NLP, một người có phong cách tiếp nhận và xử lý công việc thiên về Visual (Hình ảnh / Thị giác) có đặc điểm nổi bật nào?',
                'option_a' => 'Dễ tiếp thu và xử lý công việc thông qua hình ảnh, mẫu thiết kế trực quan, ví dụ minh họa và quan sát thực tế.',
                'option_b' => 'Chỉ tiếp thu thông tin qua việc nghe giảng giải bằng lời nói và nhạy cảm với âm điệu.',
                'option_c' => 'Phải vận động thể chất liên tục mới có thể nắm bắt được yêu cầu của công việc.',
                'option_d' => 'Chỉ dựa vào cảm xúc nhất thời mà không cần quan sát hình ảnh hay dữ liệu thực tế.',
                'correct_option' => 'A',
                'explanation' => 'Phong cách Visual (Hình ảnh) giúp tiếp nhận thông tin tốt nhất qua thị giác, sơ đồ, giao diện và quan sát thực tế.',
                'difficulty' => 'easy',
                'points' => 10,
            ],
            [
                'position_category' => 'general',
                'position_id' => null,
                'question' => 'Theo mô hình trắc nghiệm DISC (cách làm việc), đặc điểm cốt lõi của người thiên về nhóm C (Cẩn trọng – Conscientiousness) là gì?',
                'option_a' => 'Thích ra quyết định nhanh, chấp nhận rủi ro cao và không quan tâm đến tiểu tiết.',
                'option_b' => 'Chú ý đến chi tiết, yêu cầu tính chính xác cao, chu đáo và luôn muốn hiểu rõ bản chất vấn đề trước khi thực hiện.',
                'option_c' => 'Thích giao lưu hướng ngoại, nói nhiều nhưng không bao giờ tuân thủ quy trình làm việc.',
                'option_d' => 'Thụ động, không có chính kiến và né tránh hoàn toàn trách nhiệm.',
                'correct_option' => 'B',
                'explanation' => 'Nhóm C (Cẩn trọng) có tư duy chi tiết, cẩn thận, yêu cầu độ chính xác cao và làm việc có quy chuẩn rõ ràng.',
                'difficulty' => 'medium',
                'points' => 10,
            ],
            [
                'position_category' => 'general',
                'position_id' => null,
                'question' => 'Trong trắc nghiệm tính cách MBTI, người có xu hướng Hướng nội (I - Introversion) kết hợp Cảm xúc (F - Feeling) thường thể hiện phẩm chất nào?',
                'option_a' => 'Tính cách trầm tĩnh, quan sát sâu sắc, coi trọng sự hài hòa và cân bằng giữa tính thực tế với khả năng sáng tạo.',
                'option_b' => 'Thích thể hiện bản thân trước đám đông và thường đưa ra quyết định độc đoán, lạnh lùng.',
                'option_c' => 'Bốc đồng, thay đổi liên tục và không thể gắn kết với các thành viên trong đội ngũ.',
                'option_d' => 'Không thích suy nghĩ sâu, chỉ làm việc theo thói quen máy móc.',
                'correct_option' => 'A',
                'explanation' => 'Người thuộc nhóm I-F có sự thấu cảm, coi trọng sự hòa thuận trong tập thể, biết lắng nghe và làm việc sâu sắc.',
                'difficulty' => 'medium',
                'points' => 10,
            ],
            [
                'position_category' => 'general',
                'position_id' => null,
                'question' => 'Dưới góc độ phát triển năng lực cá nhân và số học (con số đường đời số 9), giá trị cốt lõi nào giúp ứng viên gắn bó và cống hiến lâu dài tại AZ Media?',
                'option_a' => 'Chỉ mong muốn nhận hỗ trợ phụ cấp mà không quan tâm đến giá trị công việc mang lại.',
                'option_b' => 'Lòng trắc ẩn, tính bao dung, tinh thần trách nhiệm cao và mong muốn mang lại những giá trị tích cực cho cộng đồng.',
                'option_c' => 'Cạnh tranh gay gắt với đồng nghiệp để giành quyền lợi cá nhân.',
                'option_d' => 'Làm việc riêng lẻ, không hòa nhập văn hóa và từ chối học hỏi thêm công nghệ mới.',
                'correct_option' => 'B',
                'explanation' => 'Số đường đời 9 đại diện cho tinh thần trách nhiệm, lòng bao dung, trực giác tốt và sứ mệnh kiến tạo giá trị cho xã hội.',
                'difficulty' => 'easy',
                'points' => 10,
            ],
        ];

        foreach ($questions as $q) {
            TestQuestion::updateOrCreate(
                ['question' => $q['question']],
                $q
            );
        }

        $this->call(AZMediaEmailTemplateSeeder::class);

        // 6. Seed Candidates & Applications thực tế (Đặc biệt có sinh viên Nguyễn Nhật Linh Ân từ file bên trái!)
        $candidatesData = [
            [
                'name' => 'Nguyễn Nhật Linh Ân',
                'email' => 'linhannguyennhat00@gmail.com',
                'phone' => '0968825068',
                'university' => 'Cao đẳng Đà Nẵng (DNC)',
                'major' => 'Công nghệ Thông tin (24CNTT1A)',
                'academic_year' => 'Năm 2',
                'gpa' => 3.85,
                'github_url' => 'https://github.com/nhatlinhan',
                'portfolio_url' => 'https://portfolio.azmedia.com.vn/linhan',
                'working_shift' => 'fulltime',
                'address' => 'Hòa Cường, Hải Châu, Đà Nẵng',
                // Application details
                'app_code' => 'AZ-2026-0732', // Mã ứng viên gắn liền với MSSV 24C0732!
                'position_key' => 'backend',
                'status' => 'offered',
                'stage_step' => 5,
                'cover_letter' => 'Em là sinh viên lớp 24CNTT1A khoa CNTT trường Cao đẳng Đà Nẵng. Em mong muốn được thực tập tại AZ Media chi nhánh Đà Nẵng theo hướng dẫn của thầy Đặng Quý Linh để nghiên cứu và xây dựng hệ thống website tuyển dụng thực tập sinh, nắm vững bản chất kiến trúc MVC/Laravel và biến lý thuyết thành hành động theo đúng triết lý A-Z-M của công ty.',
                'cv_filename' => 'CV_Nguyen_Nhat_Linh_An_24CNTT1A.pdf',
                'cv_path' => 'uploads/cvs/CV_Nguyen_Nhat_Linh_An_24CNTT1A.pdf',
                'interview_time' => '2026-10-10 09:30:00',
                'interview_type' => 'offline',
                'interview_location' => 'Văn phòng AZ Media - 84 Nguyễn Hữu Dật, P. Hòa Cường, Q. Hải Châu, TP. Đà Nẵng',
                'interview_link' => 'https://meet.google.com/azm-dnc-tech',
                'test_score' => 95.0,
                'eval_scores' => [
                    'tech' => 9.5,
                    'logic' => 9.0,
                    'attitude' => 10.0,
                    'comm' => 9.0,
                    'rec' => 'pass',
                    'comment' => 'Sinh viên nắm rất vững kiến thức lập trình Web nâng cao, thành thạo Laravel, CSDL MySQL và tinh thần học hỏi rất cao. Đạt 100% tiêu chí văn hóa "Thầy giỏi - Bạn tốt - Sách hay". Đề xuất tiếp nhận thực tập và cấp học bổng hỗ trợ dự án.'
                ]
            ],
            [
                'name' => 'Trần Văn Hoàng',
                'email' => 'hoang.tran@gmail.com',
                'phone' => '0912345678',
                'university' => 'Đại học Bách Khoa - ĐH Đà Nẵng',
                'major' => 'Kỹ thuật Phần mềm',
                'academic_year' => 'Năm 3',
                'gpa' => 3.45,
                'github_url' => 'https://github.com/hoangtran-dev',
                'portfolio_url' => 'https://hoangtran.dev',
                'working_shift' => 'morning',
                'address' => 'Liên Chiểu, Đà Nẵng',
                'app_code' => 'AZ-2026-1021',
                'position_key' => 'frontend',
                'status' => 'interviewing',
                'stage_step' => 4,
                'cover_letter' => 'Em có kinh nghiệm làm việc với React và Tailwind CSS, mong muốn ứng tuyển vị trí Thực tập sinh Frontend để phát triển sản phẩm SPA cho AZ Media.',
                'cv_filename' => 'CV_Tran_Van_Hoang_DUT.pdf',
                'cv_path' => 'uploads/cvs/CV_Tran_Van_Hoang_DUT.pdf',
                'interview_time' => '2026-10-15 14:00:00',
                'interview_type' => 'online',
                'interview_location' => 'Phỏng vấn Online qua Google Meet',
                'interview_link' => 'https://meet.google.com/azm-interview-dut',
                'test_score' => 85.0,
                'eval_scores' => [
                    'tech' => 8.5,
                    'logic' => 8.0,
                    'attitude' => 9.0,
                    'comm' => 8.5,
                    'rec' => 'consider',
                    'comment' => 'Kỹ năng Frontend tốt, responsive sạch sẽ, đang chờ phỏng vấn trực tiếp vòng 2.'
                ]
            ],
            [
                'name' => 'Lê Thị Phương Thảo',
                'email' => 'thaole.design@gmail.com',
                'phone' => '0935123456',
                'university' => 'ĐH CNTT & Truyền thông Việt - Hàn (VKU)',
                'major' => 'Truyền thông Đa phương tiện',
                'academic_year' => 'Năm 4',
                'gpa' => 3.60,
                'github_url' => null,
                'portfolio_url' => 'https://behance.net/thaole_uiux',
                'working_shift' => 'flexible',
                'address' => 'Ngũ Hành Sơn, Đà Nẵng',
                'app_code' => 'AZ-2026-2045',
                'position_key' => 'uiux',
                'status' => 'tested',
                'stage_step' => 3,
                'cover_letter' => 'Em đam mê thiết kế giao diện Figma và nghiên cứu Design System. Em muốn đồng hành xây dựng giao diện tươi trẻ cho AZ Media.',
                'cv_filename' => 'CV_Le_Thi_Phuong_Thao_VKU.pdf',
                'cv_path' => 'uploads/cvs/CV_Le_Thi_Phuong_Thao_VKU.pdf',
                'interview_time' => null,
                'interview_type' => null,
                'interview_location' => null,
                'interview_link' => null,
                'test_score' => 80.0,
                'eval_scores' => null
            ],
            [
                'name' => 'Phạm Minh Tuấn',
                'email' => 'tuan.pham@gmail.com',
                'phone' => '0988776655',
                'university' => 'Đại học Duy Tân (DTU)',
                'major' => 'Công nghệ Phần mềm',
                'academic_year' => 'Năm 3',
                'gpa' => 3.20,
                'github_url' => 'https://github.com/tuanpham-qa',
                'portfolio_url' => null,
                'working_shift' => 'afternoon',
                'address' => 'Thanh Khê, Đà Nẵng',
                'app_code' => 'AZ-2026-3088',
                'position_key' => 'tester',
                'status' => 'test_sent',
                'stage_step' => 2,
                'cover_letter' => 'Em muốn thực tập vị trí QA Tester để trau dồi kỹ năng viết Test Case và bảo đảm chất lượng sản phẩm.',
                'cv_filename' => 'CV_Pham_Minh_Tuan_DTU.pdf',
                'cv_path' => 'uploads/cvs/CV_Pham_Minh_Tuan_DTU.pdf',
                'interview_time' => null,
                'interview_type' => null,
                'interview_location' => null,
                'interview_link' => null,
                'test_score' => null,
                'eval_scores' => null
            ],
            [
                'name' => 'Đỗ Hoàng Nam',
                'email' => 'nam.do@gmail.com',
                'phone' => '0905112233',
                'university' => 'ĐH Sư phạm Kỹ thuật - ĐH Đà Nẵng',
                'major' => 'Công nghệ Thông tin',
                'academic_year' => 'Năm 2',
                'gpa' => 2.90,
                'github_url' => 'https://github.com/namdo',
                'portfolio_url' => null,
                'working_shift' => 'morning',
                'address' => 'Cẩm Lệ, Đà Nẵng',
                'app_code' => 'AZ-2026-4112',
                'position_key' => 'backend',
                'status' => 'applied',
                'stage_step' => 1,
                'cover_letter' => 'Em mới hoàn thành môn lập trình web và muốn nộp đơn học hỏi tại AZ Media.',
                'cv_filename' => 'CV_Do_Hoang_Nam_UTE.pdf',
                'cv_path' => 'uploads/cvs/CV_Do_Hoang_Nam_UTE.pdf',
                'interview_time' => null,
                'interview_type' => null,
                'interview_location' => null,
                'interview_link' => null,
                'test_score' => null,
                'eval_scores' => null
            ],
            [
                'name' => 'Ngô Bảo Trâm',
                'email' => 'tram.ngo@gmail.com',
                'phone' => '0977443322',
                'university' => 'Đại học FPT Đà Nẵng',
                'major' => 'Digital Marketing',
                'academic_year' => 'Năm 3',
                'gpa' => 3.50,
                'github_url' => null,
                'portfolio_url' => 'https://tiktok.com/@tramngo_mkt',
                'working_shift' => 'flexible',
                'address' => 'Sơn Trà, Đà Nẵng',
                'app_code' => 'AZ-2026-5220',
                'position_key' => 'marketing',
                'status' => 'offered',
                'stage_step' => 5,
                'cover_letter' => 'Em có kinh nghiệm sáng tạo nội dung video TikTok ngắn và mong muốn lan tỏa hình ảnh AZ Media với Slogan "Định hình tư duy – Chinh phục thị trường số".',
                'cv_filename' => 'CV_Ngo_Bao_Tram_FPT.pdf',
                'cv_path' => 'uploads/cvs/CV_Ngo_Bao_Tram_FPT.pdf',
                'interview_time' => '2026-10-08 10:00:00',
                'interview_type' => 'offline',
                'interview_location' => '84 Nguyễn Hữu Dật, Hải Châu, Đà Nẵng',
                'interview_link' => null,
                'test_score' => 90.0,
                'eval_scores' => [
                    'tech' => 9.0,
                    'logic' => 9.0,
                    'attitude' => 9.5,
                    'comm' => 10.0,
                    'rec' => 'pass',
                    'comment' => 'Năng động, có khả năng tư duy truyền thông nhạy bén, rất phù hợp phát triển các kênh TikTok và Threads của AZ Media.'
                ]
            ],
            [
                'name' => 'Hoàng Khắc Huy',
                'email' => 'huy.hoang@gmail.com',
                'phone' => '0944889900',
                'university' => 'Đại học Kinh tế - ĐH Đà Nẵng',
                'major' => 'Thương mại Điện tử',
                'academic_year' => 'Năm 4',
                'gpa' => 2.50,
                'github_url' => null,
                'portfolio_url' => null,
                'working_shift' => 'flexible',
                'address' => 'Ngũ Hành Sơn, Đà Nẵng',
                'app_code' => 'AZ-2026-6331',
                'position_key' => 'marketing',
                'status' => 'rejected',
                'stage_step' => 0,
                'cover_letter' => 'Em muốn xin thực tập lấy dấu mộc trường.',
                'cv_filename' => 'CV_Hoang_Khac_Huy.pdf',
                'cv_path' => 'uploads/cvs/CV_Hoang_Khac_Huy.pdf',
                'interview_time' => null,
                'interview_type' => null,
                'interview_location' => null,
                'interview_link' => null,
                'test_score' => 45.0,
                'eval_scores' => [
                    'tech' => 4.0,
                    'logic' => 4.5,
                    'attitude' => 5.0,
                    'comm' => 5.0,
                    'rec' => 'fail',
                    'comment' => 'Mục tiêu thực tập chưa rõ ràng, chưa thể hiện được sự cam kết với văn hóa công ty. Đã gửi thư cảm ơn và lưu trữ hồ sơ.'
                ]
            ],
        ];

        foreach ($candidatesData as $cData) {
            $candidate = Candidate::updateOrCreate(
                ['email' => $cData['email']],
                [
                    'name' => $cData['name'],
                    'phone' => $cData['phone'],
                    'university' => $cData['university'],
                    'major' => $cData['major'],
                    'academic_year' => $cData['academic_year'],
                    'gpa' => $cData['gpa'],
                    'github_url' => $cData['github_url'],
                    'portfolio_url' => $cData['portfolio_url'],
                    'working_shift' => $cData['working_shift'],
                    'address' => $cData['address'],
                ]
            );

            $pos = $posRecords[$cData['position_key']] ?? $posRecords['backend'];

            $app = Application::updateOrCreate(
                ['application_code' => $cData['app_code']],
                [
                    'candidate_id' => $candidate->id,
                    'position_id' => $pos->id,
                    'cv_path' => $cData['cv_path'],
                    'cv_filename' => $cData['cv_filename'],
                    'cover_letter' => $cData['cover_letter'],
                    'status' => $cData['status'],
                    'stage_step' => $cData['stage_step'],
                    'interview_time' => $cData['interview_time'],
                    'interview_type' => $cData['interview_type'],
                    'interview_location' => $cData['interview_location'],
                    'interview_link' => $cData['interview_link'],
                    'assigned_mentor_id' => $mentorUser ? $mentorUser->id : null,
                ]
            );

            // Test result nếu có
            if ($cData['test_score'] !== null) {
                CandidateTest::updateOrCreate(
                    ['application_id' => $app->id],
                    [
                        'total_questions' => 10,
                        'correct_answers' => round($cData['test_score'] / 10),
                        'score' => $cData['test_score'],
                        'time_spent_seconds' => rand(600, 1100),
                        'passed' => ($cData['test_score'] >= 70),
                        'completed_at' => now()->subDays(rand(1, 5)),
                    ]
                );
            }

            // Evaluation scorecard nếu có
            if (!empty($cData['eval_scores'])) {
                $ev = $cData['eval_scores'];
                $avg = ($ev['tech'] + $ev['logic'] + $ev['attitude'] + $ev['comm']) / 4;
                Evaluation::updateOrCreate(
                    ['application_id' => $app->id, 'evaluator_id' => $mentorUser ? $mentorUser->id : 1],
                    [
                        'evaluator_name' => 'Lê Đình Quang',
                        'evaluator_role' => 'mentor',
                        'technical_score' => $ev['tech'],
                        'logic_score' => $ev['logic'],
                        'attitude_score' => $ev['attitude'],
                        'communication_score' => $ev['comm'],
                        'average_score' => $avg,
                        'strengths' => 'Nắm chắc kiến thức nền tảng, có tư duy logic tốt, nhiệt tình và trách nhiệm.',
                        'weaknesses' => 'Cần tích lũy thêm kinh nghiệm làm việc thực tế với hệ thống lớn.',
                        'general_comment' => $ev['comment'],
                        'recommendation' => $ev['rec'],
                    ]
                );
            }

            // Email Log mẫu
            EmailLog::create([
                'application_id' => $app->id,
                'recipient_email' => $candidate->email,
                'recipient_name' => $candidate->name,
                'template_code' => 'applied_received',
                'subject' => "[AZ Media] Xác nhận tiếp nhận hồ sơ - {$candidate->name} - {$app->application_code}",
                'body_preview' => "Hồ sơ ứng tuyển vị trí {$pos->title} đã được tiếp nhận thành công vào hệ thống AZ Media.",
                'status' => 'sent',
                'sent_at' => now()->subDays(rand(2, 6)),
            ]);
        }
    }
}
