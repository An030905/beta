<?php
declare(strict_types=1);

$navItems = [
    'lich-chieu' => ['label' => 'LỊCH CHIẾU THEO RẠP', 'url' => 'lich-chieu.php'],
    'phim' => ['label' => 'PHIM', 'url' => 'phim.php'],
    'rap' => ['label' => 'RẠP', 'url' => 'rap.php'],
    'gia-ve' => ['label' => 'GIÁ VÉ', 'url' => 'gia-ve.php'],
    'tin-moi' => ['label' => 'TIN MỚI VÀ ƯU ĐÃI', 'url' => 'tin-moi-va-uu-dai.php'],
    'nhuong-quyen' => ['label' => 'NHƯỢNG QUYỀN', 'url' => 'nhuong-quyen.php'],
    'thanh-vien' => ['label' => 'THÀNH VIÊN', 'url' => '#'],
];

$cinemas = [
    ['name' => 'Beta Thái Nguyên', 'address' => 'Tầng 3, TTTM Việt Thái, Hoàng Văn Thụ, Thái Nguyên', 'hotline' => '0867 460 053'],
    ['name' => 'Beta Mỹ Đình', 'address' => 'Tầng hầm B1, Golden Palace, Mễ Trì, Hà Nội', 'hotline' => '0866 154 610'],
    ['name' => 'Beta Giải Phóng', 'address' => 'Tầng 3, IPH Giải Phóng, Hà Nội', 'hotline' => '0585 680 360'],
    ['name' => 'Beta Thanh Xuân', 'address' => 'Tầng hầm B1, tòa nhà Artemis, Hà Nội', 'hotline' => '082 4812878'],
    ['name' => 'Beta Biên Hòa', 'address' => 'Tầng 6, The Pegasus Plaza, Đồng Nai', 'hotline' => '0979 460 002'],
    ['name' => 'Beta Nha Trang', 'address' => 'Số 10 Hoàng Hoa Thám, Khánh Hòa', 'hotline' => '0399 475 165'],
];

$movies = [
    [
        'title' => 'Phi Phong: Quỷ Máu...',
        'age' => 'T16',
        'genre' => 'Kinh dị, Giật gân',
        'duration' => '120 phút',
        'status' => 'Đang chiếu',
        'image' => 'files.betacorp.vn/media/images/2026/03/26/anh-chup-man-hinh-2026-03-26-114032-114119-260326-54.png',
        'trailer' => 'https://www.youtube.com/embed/LDvCnwE6TtA',
        'category' => 'now',
        'hot' => true,
        'times' => ['09:30', '12:15', '15:40', '19:20', '21:45'],
    ],
    [
        'title' => 'Anh Hùng',
        'age' => 'T13',
        'genre' => 'Tâm lý, Gia đình',
        'duration' => '122 phút',
        'status' => 'Đang chiếu',
        'image' => 'files.betacorp.vn/media/images/2026/03/31/400wx633h-113142-310326-81.jpg',
        'trailer' => 'https://www.youtube.com/embed/P74tpiZ8kuU',
        'category' => 'now',
        'hot' => true,
        'times' => ['10:00', '13:20', '16:30', '20:00'],
    ],
    [
        'title' => 'Đại Tiệc Trăng Máu...',
        'age' => 'T16',
        'genre' => 'Hài hước, Kinh dị',
        'duration' => '130 phút',
        'status' => 'Đang chiếu',
        'image' => 'files.betacorp.vn/media/images/2026/04/16/400x633-102941-160426-44.jpg',
        'trailer' => 'https://www.youtube.com/embed/NZ9-wGErh4o',
        'category' => 'special',
        'hot' => true,
        'times' => ['08:45', '11:50', '17:15', '22:00'],
    ],
    [
        'title' => 'Heo Năm Móng',
        'age' => 'T18',
        'genre' => 'Kinh dị',
        'duration' => '103 phút',
        'status' => 'Đang chiếu',
        'image' => 'files.betacorp.vn/media/images/2026/04/08/anh-chup-man-hinh-2026-04-08-161626-161707-080426-39.png',
        'trailer' => 'https://www.youtube.com/embed/ShknvbpzZxg',
        'category' => 'now',
        'hot' => true,
        'times' => ['18:30', '20:45'],
    ],
    [
        'title' => 'Hẹn Em Ngày Nhật Thực',
        'age' => 'C16',
        'genre' => 'Tình cảm, Tâm lý',
        'duration' => '110 phút',
        'status' => 'Sắp chiếu',
        'image' => 'files.betacorp.vn/media/images/2026/03/18/teaser-hennt-cinema-150342-180326-62.jpg',
        'trailer' => 'https://www.youtube.com/embed/xeuiol66BkA',
        'category' => 'coming',
        'hot' => false,
        'times' => ['19:10', '21:30'],
    ],
    [
        'title' => 'Phim Shin - Cậu Bé Bút Chì',
        'age' => 'P',
        'genre' => 'Hoạt hình, Gia đình',
        'duration' => '105 phút',
        'status' => 'Đang chiếu',
        'image' => 'files.betacorp.vn/media/images/2026/04/23/poster-shin-2020-4x5-174632-230426-77.png',
        'trailer' => 'https://www.youtube.com/embed/KyyoTlt5VJo',
        'category' => 'now',
        'hot' => false,
        'times' => ['09:00', '14:15', '16:10'],
    ],
];

$news = [
    [
        'slug' => 'beta-cinemas-khai-truong-uu-dai-ve-moi',
        'title' => 'Beta Cinemas khai trương ưu đãi vé mới',
        'type' => 'Khuyến mãi',
        'image' => 'files.betacorp.vn/media/images/2026/04/27/545x415-2-180615-270426-57.png',
        'summary' => 'Nhiều combo và ưu đãi vé xem phim dành cho khách hàng đặt vé online.',
        'date' => '27/04/2026',
        'content' => [
            'Beta Cinemas triển khai chương trình ưu đãi vé mới dành cho khách hàng đặt vé trực tuyến và thành viên thường xuyên.',
            'Khách hàng có thể chọn suất chiếu, rạp và combo bắp nước phù hợp ngay trên hệ thống đặt vé của Beta Cinemas.',
            'Chương trình áp dụng tại các rạp trong hệ thống theo từng khung giờ và số lượng vé ưu đãi có hạn.',
        ],
    ],
    [
        'slug' => 'thu-3-vui-ve-tai-beta-cinemas',
        'title' => 'Thứ 3 vui vẻ tại Beta Cinemas',
        'type' => 'Ưu đãi',
        'image' => 'files.betacorp.vn/media/images/2026/04/16/ctkm-545x415-134133-160426-54.jpg',
        'summary' => 'Giá vé tốt cho mọi suất chiếu vào thứ 3 hằng tuần tại hệ thống rạp Beta.',
        'date' => '16/04/2026',
        'content' => [
            'Thứ 3 hằng tuần là ngày ưu đãi đặc biệt tại Beta Cinemas với mức giá vé hấp dẫn cho nhiều suất chiếu.',
            'Ưu đãi giúp khán giả dễ dàng lên lịch xem phim cùng bạn bè, gia đình mà vẫn tối ưu chi phí.',
            'Giá vé có thể thay đổi theo rạp, phim và phòng chiếu. Vui lòng kiểm tra lịch chiếu trước khi đặt vé.',
        ],
    ],
    [
        'slug' => 'cai-app-beta-nhan-qua',
        'title' => 'Cài app Beta nhận quà',
        'type' => 'Ứng dụng',
        'image' => 'files.betacorp.vn/media/images/2026/04/16/545x415-1-091244-160426-63.png',
        'summary' => 'Đặt vé nhanh hơn, nhận thông báo lịch chiếu và ưu đãi thành viên.',
        'date' => '16/04/2026',
        'content' => [
            'Ứng dụng Beta Cinemas giúp khách hàng theo dõi phim đang chiếu, chọn ghế và đặt vé nhanh chóng.',
            'Người dùng app có thể nhận thông báo về lịch chiếu, chương trình thành viên và các ưu đãi theo từng rạp.',
            'Sau khi cài đặt, hãy đăng nhập tài khoản để tích điểm và cập nhật thông tin ưu đãi mới nhất.',
        ],
    ],
];

$ticketPrices = [
    ['label' => 'Thứ 2 - Thứ 5', 'standard' => '45.000đ', 'student' => '40.000đ', 'vip' => '55.000đ'],
    ['label' => 'Thứ 6 - Chủ nhật', 'standard' => '55.000đ', 'student' => '50.000đ', 'vip' => '65.000đ'],
    ['label' => 'Ngày lễ / suất đặc biệt', 'standard' => '65.000đ', 'student' => '60.000đ', 'vip' => '75.000đ'],
];
