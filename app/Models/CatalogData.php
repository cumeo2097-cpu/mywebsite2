<?php
declare(strict_types=1);

namespace App\Models;

class CatalogData
{
    public static function trades(): array
    {
        return [
            [
                'key' => 'HVAC & Air Quality',
                'slug' => 'hvac-air-quality',
                'icon' => 'ph-thermometer',
                'hero_image' => 'services/srv_001.jpg',
                'desc' => 'High-SEER heat pumps, smart ductwork, HEPA air scrubbers & seasonal tune-ups',
                'tagline' => 'Khảo sát tải nhiệt Manual-J, lắp đặt hệ thống điều hòa trung tâm High-SEER, cân bằng gió phòng và thanh lọc không khí sạch HEPA.',
                'what_we_do' => [
                    'Đo kiểm thất thoát nhiệt từng phòng (Manual-J Load Calc) để chọn công suất máy nén chuẩn xác, không lãng phí điện.',
                    'Thi công thay thế dàn lạnh/dàn nóng Variable-Speed Trane hoặc Carrier, hút chân không đường ống gas áp suất sâu dưới 500 micron.',
                    'Bịt kín mối hở ống gió âm trần bằng Aeroseal, cân chỉnh van gió thông minh theo từng tầng và lắp đèn UV-C diệt khuẩn giàn coil.',
                    'Chạy thử kiểm tra áp suất tĩnh (Static Pressure), đo chênh lệch nhiệt độ ΔT cửa gió và đồng bộ lịch bảo dưỡng định kỳ trên hồ sơ nhà.',
                ],
                'field_checklist' => [
                    'Kiểm tra dòng khởi động máy nén (Amps), tụ điện & rơ-le bảo vệ áp suất cao/thấp.',
                    'Thông rửa đường thoát nước ngưng, đặt phao chống tràn bảo vệ trần thạch cao.',
                    'Vệ sinh cánh quạt dàn nóng, đo nồng độ CO trong phòng máy & khí thải lò sưởi.',
                    'Lắp đặt & hiệu chuẩn Smart Thermostat theo thói quen sinh hoạt của gia chủ.',
                    'Chụp ảnh hiện trường trước/sau & ký xác nhận bảo hành linh kiện 10–12 năm.',
                ],
                'brands' => 'Trane XV20i · Carrier Infinity · Mitsubishi Hyper-Heat · Ecobee Pro · EPA Section 608',
                'warranty_sla' => 'Bảo hành máy nén 10–12 năm • Phản hồi khẩn cấp trong 2–4 giờ trên 50 bang Mỹ',
            ],
            [
                'key' => 'Plumbing & Hydro',
                'slug' => 'plumbing-hydro',
                'icon' => 'ph-drop',
                'hero_image' => 'services/srv_011.jpg',
                'desc' => 'Copper repiping, tankless water heaters, hydro-jetting & slab leak repair',
                'tagline' => 'Thay ống đồng PEX-A/Type-L toàn nhà, lắp van khóa nước AI tự động ngắt rò rỉ, nội soi thông tắc áp lực cao và máy nước nóng không bình.',
                'what_we_do' => [
                    'Nội soi camera cáp quang toàn tuyến ống thoát chính, lập bản đồ độ sâu & điểm tắc/rễ cây ăn vào đường cống.',
                    'Phun rửa thủy lực Hydro-Jetting áp suất 4,000 PSI làm sạch hoàn toàn dầu mỡ, cặn vôi đóng lâu năm mà không phá vỡ thành ống.',
                    'Thay mới hệ thống cấp nước nóng/lạnh bằng đồng Type-L hoặc PEX-A Uponor không rỉ sét, lắp van tổng thông minh Flo by Moen.',
                    'Lắp máy nước nóng tuần hoàn Rinnai Tankless đạt chuẩn hiệu suất 0.96 UEF, đảm bảo nước nóng tức thì ở mọi phòng tắm biệt thự.',
                ],
                'field_checklist' => [
                    'Đo áp suất tĩnh đầu vào (PSI) & kiểm tra van giảm áp PRV bảo vệ thiết bị vệ sinh.',
                    'Thử áp lực đường ống mới gấp 1.5 lần áp vận hành trong 30 phút không sụt áp.',
                    'Kiểm tra rò rỉ bằng máy dò sóng âm (Acoustic Slab Leak Detector) dưới nền gạch/bê tông.',
                    'Xả cặn & hiệu chuẩn van trộn nhiệt chống bỏng cho phòng tắm gia đình.',
                    'Xuất biên bản Video nội soi kèm chứng nhận giảm 12% phí Bảo hiểm Nhà ở HO-5.',
                ],
                'brands' => 'Rinnai · Uponor PEX-A · Flo by Moen · Navien · UPC & IPC Certified Plumbing',
                'warranty_sla' => 'Bảo hành đường ống tới 25–35 năm • Bảo hiểm thiệt hại rò rỉ nước đi kèm',
            ],
            [
                'key' => 'Electrical & EV',
                'slug' => 'electrical-ev',
                'icon' => 'ph-lightning',
                'hero_image' => 'services/srv_021.jpg',
                'desc' => '200A/400A service panels, Tesla/EV chargers, whole-home surge & generators',
                'tagline' => 'Nâng cấp tủ điện tổng 200A–400A chuẩn NEC, kéo đường sạc xe điện 60A, chống sét lan truyền toàn nhà và máy phát điện dự phòng tự động.',
                'what_we_do' => [
                    'Đo tải tiêu thụ đỉnh thực tế của toàn ngôi nhà trước khi nâng cấp tủ điện 200A lên 400A với CB chống rò AFCI/GFCI chuẩn NEC.',
                    'Kéo ống thép luồn dây độc lập từ tủ chính ra garage để lắp trạm sạc nhanh Tesla Wall Connector hoặc J1772 60A.',
                    'Thi công trạm phát điện dự phòng Generac 24kW chạy khí gas tự động chuyển nguồn ATS sau 10 giây khi mất điện lưới.',
                    'Bắt thiết bị chống sét Type-1/Type-2 trực tiếp trên thanh cái tủ chính, bảo vệ toàn bộ thiết bị Smart Home, TV và server.',
                ],
                'field_checklist' => [
                    'Quét camera nhiệt FLIR các đầu cốt thanh cái, phát hiện điểm tiếp xúc phát nhiệt bất thường.',
                    'Đo điện trở nối đất (Ground Rod Resistance) đạt chuẩn an toàn < 25 Ohm.',
                    'Dán nhãn sơ đồ chi tiết từng mạch CB trong tủ điện bằng bảng khắc laser.',
                    'Thử nghiệm ngắt tải chuyển nguồn ATS & giả lập rò điện để kiểm tra độ nhạy ELCB.',
                    'Bàn giao hồ sơ thẩm định điện đạt chuẩn ký hợp đồng Bảo hiểm Tài sản HO-5.',
                ],
                'brands' => 'Square D · Eaton · Tesla Wall Connector · Generac · Lutron · NEC 2023 Code',
                'warranty_sla' => 'Bảo hành thi công trọn đời mối nối & tủ điện • Đạt chuẩn thanh tra thành phố Mỹ',
            ],
            [
                'key' => 'Roofing & Exterior',
                'slug' => 'roofing-exterior',
                'icon' => 'ph-house-line',
                'hero_image' => 'services/srv_031.jpg',
                'desc' => 'Architectural shingles, standing-seam metal roofs, skylights & gutter guards',
                'tagline' => 'Thay mới mái Architectural Shingles chống bão cấp 5, mái tôn Standing-Seam Kynar, cửa sổ trời lấy sáng và máng xối không rò rỉ.',
                'what_we_do' => [
                    'Bay drone chụp ảnh nhiệt toàn mặt mái để định vị tấm ván nền (OSB/Plywood) mục ẩm trước khi bóc bỏ mái cũ.',
                    'Trải lớp màng chống thấm đá tuyết Ice & Water Shield dọc thung lũng mái, ống khói và viền diềm mái chống gió lật.',
                    'Lợp hệ ngói GAF Timberline HDZ hoặc tấm Standing-Seam Kynar khóa ẩn vít, kết hợp khe thông gió Ridge Vent tản nhiệt gác mái.',
                    'Lắp máng xối nhôm đúc liền mạch 6 inch kèm lưới lọc Micromesh chống tắc lá cây, dẫn nước xa móng nhà ít nhất 6 feet.',
                ],
                'field_checklist' => [
                    'Kiểm tra độ dày và thay thế toàn bộ ván sàn mái bị ẩm mục trước khi lợp.',
                    'Bắn đinh 6 mũi/tấm theo tiêu chuẩn chống gió giật 130 mph.',
                    'Bịt kín cổ ống thông hơi, viền ống khói bằng tấm flashing nhôm/đồng nguyên khối.',
                    'Quét nam châm công suất cao khắp sân cỏ & lối xe thu hồi 100% đinh thừa sau thi công.',
                    'Cấp giấy chứng nhận Wind Mitigation giúp giảm trực tiếp phí bảo hiểm bão lũ.',
                ],
                'brands' => 'GAF Master Elite · James Hardie · Velux · Drexel Standing Seam · Miami-Dade HVHZ',
                'warranty_sla' => 'Bảo hành vật liệu 30–50 năm & chống dột thi công 15–20 năm',
            ],
            [
                'key' => 'Solar & Battery',
                'slug' => 'solar-battery',
                'icon' => 'ph-sun',
                'hero_image' => 'services/srv_040.jpg',
                'desc' => 'Monocrystalline roof arrays, Powerwall backup storage & net-metering audits',
                'tagline' => 'Thiết kế hệ thống điện mặt trời 10.4kW toàn đen cao cấp, pin lưu trữ LFP 27kWh dự phòng mất điện và tối ưu hóa hóa đơn NEM 3.0.',
                'what_we_do' => [
                    'Mô phỏng bức xạ nắng 3D theo góc mái & bóng cây quanh năm, tối ưu số lượng microinverter Enphase IQ8 từng tấm pin.',
                    'Gắn chân đế xuyên mái bọc gioăng EPDM kép chống thấm tuyệt đối, đi dây DC ẩn trong ống nhôm chuyên dụng.',
                    'Lắp đặt 2 khối pin lưu trữ LFP 27kWh kèm công tắc chuyển mạch tự động 16ms, giữ điều hòa, tủ lạnh và thiết bị y tế chạy liên tục khi mất lưới.',
                    'Cài đặt công tắc ngắt khẩn cấp Rapid Shutdown chuẩn PCCC NEC 690.12 và cấu hình biểu đồ sạc/xả theo khung giờ điện cao điểm.',
                ],
                'field_checklist' => [
                    'Kiểm tra tải trọng xà gồ mái & siết lực mô-men xoắn tất cả bu-lông khung ray.',
                    'Đo điện áp hở mạch (Voc) & thử cách điện từng chuỗi pin trước khi đấu hòa lưới.',
                    'Test ngắt lưới điện chính để kiểm chứng thời gian chuyển nguồn sang Pin < 20ms.',
                    'Cài đặt ứng dụng theo dõi sản lượng từng tấm pin trên điện thoại khách hàng.',
                    'Hoàn thiện hồ sơ nghiệm thu liên kết điện lực & bảo hiểm vỡ tấm pin thiên tai.',
                ],
                'brands' => 'REC Alpha Pure · Enphase IQ8 · Tesla Powerwall · NEC 690.12 Rapid Shutdown',
                'warranty_sla' => 'Bảo hành hiệu suất pin 25 năm • Pin lưu trữ LFP bảo hành 10 năm dung lượng',
            ],
            [
                'key' => 'Smart Home & Security',
                'slug' => 'smart-home-security',
                'icon' => 'ph-cpu',
                'hero_image' => 'services/srv_049.jpg',
                'desc' => '4K perimeter CCTV, Lutron lighting, mesh fiber, automated shades & access',
                'tagline' => 'Camera AI 4K quan sát ban đêm lưu trữ cục bộ NVR, chiếu sáng rèm tự động Lutron, Wi-Fi 7 phủ 100% biệt thự và cảm biến rò nước 24 điểm.',
                'what_we_do' => [
                    'Kéo cáp mạng Cat6A & cáp quang nội bộ tới từng tầng, lắp tủ rack tiêu chuẩn với các điểm phát Wi-Fi 7 âm trần không góc chết.',
                    'Bố trí 8 camera PoE 4K ban đêm chuẩn IP67 có nhận diện biển số xe cổng vào và cảnh báo xâm nhập hàng rào.',
                    'Tích hợp kịch bản ánh sáng Lutron HomeWorks & rèm motor tự động theo giờ mặt trời mọc/lặn qua kết nối Matter nội bộ bảo mật.',
                    'Đặt 24 cảm biến rò rỉ nước, đóng băng đường ống & vỡ kính gắn kết trực tiếp về ứng dụng cảnh báo tức thì của chủ nhà.',
                ],
                'field_checklist' => [
                    'Đo kiểm thông mạch toàn bộ đầu bấm Cat6A đạt chuẩn 10Gbps và gắn UPS dự phòng tủ mạng.',
                    'Căn góc nhìn camera không bị lóa đèn đường, kiểm tra lưu trữ NVR đủ 30–60 ngày.',
                    'Thử nghiệm độ nhạy cảm biến rò rỉ nước & kịch bản tự ngắt van nước chính.',
                    'Phân quyền truy cập khóa cửa vân tay/mã PIN riêng cho chủ nhà và nhân sự bảo trì.',
                    'Cấp chứng nhận giảm 8% phí Bảo hiểm An ninh Tài sản.',
                ],
                'brands' => 'UniFi Protect · Axis 4K · Lutron HomeWorks · Sonos Architectural · Matter Local Hub',
                'warranty_sla' => 'Bảo hành phần cứng 3–8 năm & hỗ trợ tinh chỉnh kịch bản từ xa trọn đời',
            ],
            [
                'key' => 'Kitchen & Bath Remodel',
                'slug' => 'kitchen-bath-remodel',
                'icon' => 'ph-cooking-pot',
                'hero_image' => 'services/srv_058.jpg',
                'desc' => 'Quartz waterfalls, custom cabinetry, radiant heated marble baths & steam showers',
                'tagline' => 'Cải tạo đảo bếp đá Calacatta Quartz, hệ tủ gỗ sồi cắt nổi, phòng tắm không gờ kính cường lực Schluter và sưởi sàn đá Marble.',
                'what_we_do' => [
                    'Đo đạc laser 3D hiện trạng phòng bếp/tắm, che chắn nilon áp suất âm chống bụi lan ra các khu vực sinh hoạt khác.',
                    'Gia công và lắp ghép đảo bếp đá Quartz ghép mí waterfall liền mạch, chậu rửa âm bàn và vòi nước sôi/RO trực tiếp.',
                    'Thi công phòng tắm đứng không gờ với hệ màng chống thấm Schluter Kerdi liên hoàn sàn-tường, kèm sưởi sàn điện Nuheat lập trình.',
                    'Lắp hệ tủ gỗ sồi trắng với bản lề giảm chấn Blum trọn đời, hệ thống xông hơi tinh dầu & gương sấy chống mờ.',
                ],
                'field_checklist' => [
                    'Ngâm thử nước chống thấm sàn phòng tắm 24 giờ (Flood Test) trước khi lát đá.',
                    'Kiểm tra ổ cắm điện vùng ẩm ướt dùng đúng chuẩn GFCI & nối đất an toàn.',
                    'Cân bằng mặt đá bằng thước laser sai số dưới 1mm toàn chiều dài đảo bếp.',
                    'Thử hệ thống hút mùi bếp, áp lực vòi sen mưa và nhiệt độ máy xông hơi.',
                    'Vệ sinh chi tiết công nghiệp & ký biên bản nghiệm thu bàn giao 5 sao.',
                ],
                'brands' => 'Sub-Zero · Wolf · Schluter-KERDI · Nuheat · Blum Hardware · Kohler LuxStone',
                'warranty_sla' => 'Bảo hành chống thấm Schluter 15 năm • Bảo hành bản lề & tủ bếp trọn đời',
            ],
            [
                'key' => 'Flooring & Carpentry',
                'slug' => 'flooring-carpentry',
                'icon' => 'ph-layers',
                'hero_image' => 'services/srv_067.jpg',
                'desc' => 'White oak hardwood, Italian porcelain, acoustic stairs & bespoke millwork',
                'tagline' => 'Lát sàn gỗ Sồi trắng Châu Âu bản rộng, gạch khổ lớn Ý 48x48, cầu thang gỗ kính nổi và hệ tủ âm tường phòng thay đồ.',
                'what_we_do' => [
                    'Xử lý tạo phẳng nền bê tông bằng vữa tự san phẳng, trải lớp màng ngăn ẩm hơi nước và đệm tiêu âm bước chân IIC > 65.',
                    'Lắp đặt sàn gỗ Sồi trắng Châu Âu hoặc đánh bóng lại sàn gỗ cũ không bụi bằng hệ máy hút HEPA Bona Traffic HD.',
                    'Thi công ốp lát gạch khổ lớn 48x48 nhập khẩu Ý bằng hệ thống cân bằng ke vít chống vênh mép.',
                    'Đóng mới cầu thang gỗ kết hợp lan can kính cường lực không trụ, tủ sách âm tường có cửa giấu bí mật và tủ Walk-in Closet.',
                ],
                'field_checklist' => [
                    'Đo độ ẩm nền xi măng/gỗ bằng ẩm kế chuyên dụng đảm bảo < 12% trước khi lát.',
                    'Ủ gỗ thích nghi độ ẩm trong phòng lắp đặt ít nhất 48–72 giờ trước thi công.',
                    'Kiểm tra độ cao cổ bậc & lan can cầu thang đạt đúng quy chuẩn xây dựng IRC Mỹ.',
                    'Hoàn thiện bề mặt bằng sơn phủ gốc nước không VOC an toàn cho trẻ em.',
                    'Tặng kèm bảo hiểm ngập nước sàn gỗ 12 tháng đầu.',
                ],
                'brands' => 'Bona Traffic HD · Duchateau Oak · Italian Porcelain · IRC Stair Code · FSC Timber',
                'warranty_sla' => 'Bảo hành kết cấu sàn 20–30 năm • Bảo hành phụ kiện tủ gỗ trọn đời',
            ],
            [
                'key' => 'Pool, Patio & Landscape',
                'slug' => 'pool-patio-landscape',
                'icon' => 'ph-swimming-pool',
                'hero_image' => 'services/srv_076.jpg',
                'desc' => 'Saltwater pool automation, travertine decks, outdoor kitchens & irrigation',
                'tagline' => 'Tự động hóa hồ bơi nước mặn Pentair, lát sân đá Travertine mát chân, bếp nướng ngoài trời và giàn mái che chớp xoay cảm biến mưa.',
                'what_we_do' => [
                    'Nâng cấp bộ lọc & bơm biến tần kèm hệ thống điện phân muối tự động cân bằng pH, điều khiển sưởi hồ & đèn LED qua app.',
                    'Thay mới viền hồ & lát sân hiên bằng đá tự nhiên Travertine chống trơn trượt và không giữ nhiệt dưới nắng gắt.',
                    'Xây dựng khu bếp BBQ ngoài trời bằng thép không gỉ 304, lò nướng pizza, chậu rửa và giàn pergola nhôm xoay lá tự động đóng khi mưa.',
                    'Lắp hệ tưới nhỏ giọt 12 vùng thông minh Rachio kết hợp cảm biến độ ẩm đất, tự động bỏ qua lịch tưới khi dự báo có mưa.',
                ],
                'field_checklist' => [
                    'Kiểm tra tiếp địa đẳng thế (Equipotential Bonding) an toàn điện quanh thành hồ bơi.',
                    'Đo độ cân bằng hóa học nước (Clo, pH, Độ kiềm, Muối) trước khi bàn giao.',
                    'Thử áp suất gas đường dẫn ra khu bếp BBQ & kiểm tra van khóa khẩn cấp.',
                    'Kiểm tra cảm biến mưa trên giàn pergola nhôm đóng mở mượt ở sức gió 120 mph.',
                    'Hướng dẫn chủ nhà vận hành lịch lọc hồ bơi & tưới cây tự động trên điện thoại.',
                ],
                'brands' => 'Pentair IntelliCenter · PebbleTec · Travertine Stone · Rachio Smart · StruXure Pergola',
                'warranty_sla' => 'Bảo hành bề mặt hồ bơi & đá 15 năm • Bảo hành thiết bị tự động 5 năm',
            ],
            [
                'key' => 'Inspection & Waterproofing',
                'slug' => 'inspection-waterproofing',
                'icon' => 'ph-shield-check',
                'hero_image' => 'services/srv_085.jpg',
                'desc' => 'FLIR thermal moisture scans, French drains, crawlspace encapsulation & radon',
                'tagline' => 'Kiểm định 200 điểm mua biệt thự, quét nhiệt phát hiện ẩm ngầm, bọc kín gầm sàn 20-mil, chống ngập tầng hầm và xử lý khí Radon EPA.',
                'what_we_do' => [
                    'Thực hiện thẩm định 200 hạng mục kết cấu, mái, điện, nước & nền móng bằng camera nhiệt FLIR và drone trước khi xuống tiền mua nhà.',
                    'Đào rãnh thoát nước ngầm French Drain dọc chân tường tầng hầm dẫn về hố bơm chìm 2 bơm có ắc quy dự phòng mất điện.',
                    'Trải bạt chống ẩm dày 20-mil bọc kín toàn bộ không gian gầm sàn (Crawlspace) kết hợp máy hút ẩm công suất lớn giữ độ ẩm < 50%.',
                    'Lắp đặt ống hút chân không dưới sàn (Sub-slab Radon Mitigation) đưa nồng độ khí Radon gây hại xuống dưới 2.0 pCi/L chuẩn EPA.',
                ],
                'field_checklist' => [
                    'Quét nhiệt FLIR toàn bộ tường bao, trần dưới phòng tắm & khu vực quanh cửa sổ.',
                    'Lấy mẫu bào tử nấm mốc không khí & kiểm nghiệm mẫu nước sinh hoạt tại lab.',
                    'Kiểm tra độ lún nghiêng tường móng và đo vết nứt bằng thước đo chuyên dụng.',
                    'Đo nồng độ khí Radon liên tục trong 48 giờ sau khi lắp hệ thống hút khí.',
                    'Bàn giao báo cáo PDF thẩm định kèm bản đồ nhiệt phục vụ thương lượng giá hoặc bảo hiểm.',
                ],
                'brands' => 'FLIR Thermal · Santa Fe Dehumidifiers · EPA Radon Standard · HERS Index Audit',
                'warranty_sla' => 'Bảo hành chống thấm tầng hầm & ổn định móng cọc xoắn trọn đời có thể chuyển nhượng',
            ],
            [
                'key' => 'Appliances & Cleaning',
                'slug' => 'appliances-cleaning',
                'icon' => 'ph-sparkle',
                'hero_image' => 'services/srv_094.jpg',
                'desc' => 'Sub-Zero/Wolf calibration, ozone sanitization, duct cleaning & stone sealing',
                'tagline' => 'Hiệu chuẩn bếp Sub-Zero/Wolf cao cấp, vệ sinh đường ống gió & sấy phòng cháy, đánh bóng kim cương đá Marble và chăm sóc biệt thự White-Glove.',
                'what_we_do' => [
                    'Hiệu chuẩn nhiệt độ tủ lạnh âm Sub-Zero, điều chỉnh đầu đốt xanh bếp gas Wolf và kiểm tra gioăng kín cửa lò nướng.',
                    'Chải rửa toàn tuyến ống gió cấp/hồi điều hòa bằng chổi xoay áp lực âm HEPA và thông đường ống sấy quần áo tránh nguy cơ hỏa hoạn.',
                    'Mài phục hồi độ bóng gương bằng đĩa kim cương trên mặt bàn đá Marble/Travertine/Granite và phủ keo chống ố axit rượu vang/chanh.',
                    'Tổng vệ sinh sâu sau cải tạo chuẩn White-Glove bằng nước khử khoáng khử bụi mịn PM2.5 trên kính 3 tầng và pin năng lượng.',
                ],
                'field_checklist' => [
                    'Đo nhiệt độ thực tế ngăn đông/mát Sub-Zero & độ chính xác cảm biến nhiệt lò Wolf.',
                    'Chụp ảnh bên trong đường ống gió trước và sau khi làm sạch bằng camera nội soi.',
                    'Kiểm tra độ bóng Gloss Meter trên mặt đá tự nhiên sau khi phủ lớp chống thấm Sealant.',
                    'Đảm bảo dung dịch giặt thảm len/ghế nỉ đạt chuẩn Zero-Residue an toàn cho trẻ nhỏ.',
                    'Nghiệm thu từng phòng cùng quản gia hoặc chủ nhà trước khi rời công trình.',
                ],
                'brands' => 'Sub-Zero Factory Spec · Wolf · NFPA-96 Venting · Rotobrush Duct Clean · MB Stone Care',
                'warranty_sla' => 'Cam kết sạch bụi 100% chuẩn White-Glove • Bảo vệ bề mặt đá 5 năm',
            ],
            [
                'key' => 'Storm & Restoration',
                'slug' => 'storm-restoration',
                'icon' => 'ph-cloud-lightning',
                'hero_image' => 'services/srv_103.jpg',
                'desc' => 'Emergency water extraction, board-up, wind mitigation & S500 structural dry',
                'tagline' => 'Ứng cứu hút nước khẩn cấp 24/7, che chắn mái bão, sấy khô kết cấu chuẩn IICRC S500, xử lý nấm mốc/ám khói cháy và xuất hồ sơ Xactimate®.',
                'what_we_do' => [
                    'Có mặt trong vòng 2 giờ hút sạch nước ngập bằng máy hút xe tải chuyên dụng, cứu sàn gỗ quý bằng hệ thống thảm hút áp suất âm Injectidry.',
                    'Che bạt kín mái tốc và đóng ván bảo vệ cửa sổ vỡ do bão lốc, cấp điện máy phát tạm để duy trì hệ thống sấy.',
                    'Dựng buồng cách ly áp suất âm lọc HEPA, loại bỏ triệt để nấm mốc IICRC S520 và khử mùi khói hỏa hoạn bằng công nghệ Hydroxyl an toàn.',
                    'Lập nhật ký độ ẩm từng ngày và xuất trọn bộ báo giá bồi thường Xactimate® làm việc trực tiếp với giám định viên bảo hiểm.',
                ],
                'field_checklist' => [
                    'Đo sơ đồ ẩm (Moisture Mapping) toàn bộ tường, chân tường và sàn gỗ bằng máy đo không phá hủy.',
                    'Bố trí đủ số lượng máy thổi gió Air Mover & máy hút ẩm công nghiệp theo tính toán thể tích phòng.',
                    'Đo kiểm độ ẩm hàng ngày cho tới khi vật liệu trở về ngưỡng cân bằng khô tiêu chuẩn S500.',
                    'Lấy mẫu không khí kiểm định sau xử lý nấm mốc đạt chuẩn an toàn tái cư trú.',
                    'Đồng hành đi kiểm tra hiện trường cùng đại diện hãng bảo hiểm để tối đa mức bồi thường.',
                ],
                'brands' => 'IICRC S500 / S520 · Xactimate® Claims · Phoenix DryMAX · Injectidry · OSHA Biohazard',
                'warranty_sla' => 'Điều phối khẩn cấp 24/7 • Chứng nhận khô kết cấu & hồ sơ bồi thường bảo hiểm chuẩn Mỹ',
            ],
        ];
    }

    public static function services(): array
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $specs = [
            'HVAC & Air Quality' => [
                ['Trane XV20i Variable-Speed AC Installation', 6850, '1–2 Days', '10-Year Parts & Labor', 'Tặng 6 tháng Bảo hiểm Thiết bị Nhà ở'],
                ['Dual-Fuel Hybrid Heat Pump Conversion', 7400, '2 Days', '12-Year Compressor', 'Miễn phí Bảo hiểm Chập cháy Thiết bị'],
                ['Whole-Home HEPA MERV-16 Air Scrubber Setup', 1490, '4 Hours', '5-Year Warranty', 'Kèm gói BHYT Hỗ trợ Hô hấp Gia đình'],
                ['24-Point Seasonal HVAC Tune-Up & Coil Flush', 189, '90 Mins', '1-Year Performance', 'Ưu đãi giảm 10% Bảo hiểm HO-5'],
                ['Zoned Smart Damper & Ecobee Pro Calibration', 980, '5 Hours', '5-Year Warranty', 'Bảo vệ Lỗi Mạch Smart Thermostat'],
                ['Main Trunk & Return Ductwork Sealing (Aeroseal)', 1850, '1 Day', '10-Year Seal Guarantee', 'Tặng Gói Khử Khuẩn Không Khí 12 Tháng'],
                ['Ductless Mini-Split Suite Cooling (3-Zone)', 4600, '1 Day', '10-Year Inverter', 'Tặng 1 Năm Bảo trì Định kỳ'],
                ['Commercial Rooftop Package Unit Diagnostic', 320, '2 Hours', '90-Day Service', 'Gói Ưu tiên Bảo hiểm Tài sản'],
                ['UV-C Germicidal Coil Irradiation Lamp Install', 640, '2 Hours', '3-Year Bulb & Ballast', 'Kèm Gói Chăm sóc Sức khỏe Hô hấp'],
                ['Energy-Recovery Ventilator (ERV) Fresh Air System', 2750, '1 Day', '7-Year Core Warranty', 'Tặng Kiểm định Không khí Sạch'],
            ],
            'Plumbing & Hydro' => [
                ['Rinnai Tankless Condensing Water Heater Install', 3450, '1 Day', '12-Year Heat Exchanger', 'Tặng Bảo hiểm Rò rỉ Đường ống 1 Năm'],
                ['Whole-House PEX-A / Type-L Copper Repiping', 8900, '3 Days', '25-Year Piping Warranty', 'Tặng Bảo hiểm Thiệt hại Nước $100K'],
                ['Main Sewer Line Hydro-Jetting & Camera Scope', 540, '3 Hours', '1-Year Clear Flow', 'Kèm Báo cáo Video Chuẩn Bảo hiểm'],
                ['Smart Automatic Water Shutoff Valve (Flo by Moen)', 1150, '3 Hours', '5-Year Hardware', 'Giảm 12% Phí Bảo hiểm Nhà ở HO-5'],
                ['Trenchless Epoxy Sewer Pipe Relining (50 ft)', 5800, '1–2 Days', '35-Year Structural', 'Bảo vệ Ngập Úng Tầng Hầm'],
                ['Slab Leak Acoustic Detection & Pinpoint Bypass', 1680, '6 Hours', '10-Year Repair', 'Hồ sơ Chứng từ Bồi thường Bảo hiểm'],
                ['Whole-House 3-Stage Carbon & Water Softener', 2490, '4 Hours', '10-Year Resin Tank', 'Kèm Kiểm định Nguồn nước Sinh hoạt'],
                ['Submersible Battery-Backup Sump Pump System', 1390, '4 Hours', '5-Year Dual Pump', 'Kèm Bảo hiểm Ngập Lụt Cơ bản'],
                ['Gas Line Pressure Test & Outdoor BBQ Manifold', 780, '3 Hours', '5-Year Leak Free', 'Chứng nhận An toàn Khí đốt Tiểu bang'],
                ['Luxury Rain Shower & Thermostatic Valve Upgrade', 1950, '1 Day', '10-Year Valve Body', 'Miễn phí Bảo dưỡng Chống thấm 12T'],
            ],
            'Electrical & EV' => [
                ['200A to 400A Heavy-Up Main Electrical Panel', 4850, '1 Day', 'Lifetime Workmanship', 'Tặng Bảo hiểm Cháy nổ Điện 2 Năm'],
                ['Level-2 Tesla / J1772 60A Garage EV Charger', 1290, '3 Hours', '5-Year Conduit & Breaker', 'Tặng Bảo hiểm Trạm Sạc Tại Nhà'],
                ['Generac 24kW Whole-Home Standby Generator', 9600, '2 Days', '5-Year Comprehensive', 'Tặng 1 Năm Bảo trì & Bảo hiểm Bão'],
                ['Whole-House Type-1/2 Lightning & Surge Arrestor', 680, '2 Hours', '$75K Connected Equip', 'Bảo vệ Toàn bộ Thiết bị Điện tử'],
                ['Architectural Recessed LED & Lutron Dimmer Pkg', 2250, '1 Day', '5-Year Driver', 'Tiết kiệm Điện & An toàn Cháy chập'],
                ['Knob-and-Tube / Aluminum Wiring Safety Upgrade', 6400, '3 Days', '20-Year NEC Code', 'Đủ điều kiện Ký hợp đồng Bảo hiểm HO-5'],
                ['Underground Pool & Landscape Low-Voltage Lighting', 1890, '1 Day', '5-Year Transformer', 'Bảo hành Chống nước IP68'],
                ['Dedicated Server & Home Studio Clean Power Circuit', 920, '3 Hours', '5-Year Grounding', 'Kèm Đo kiểm Tải Điện Tử'],
                ['Dual Smoke, CO & Heat Interconnected Life-Safety', 740, '3 Hours', '10-Year Sealed Sensor', 'Giảm Phí Bảo hiểm Y tế & Tài sản'],
                ['Whole-Home Real-Time Energy Circuit Monitor Pro', 610, '2 Hours', '5-Year Clamp Sensor', 'Cảnh báo Rò điện & Quá tải Tức thì'],
            ],
            'Roofing & Exterior' => [
                ['GAF Timberline HDZ Architectural Shingle Roof', 12800, '2 Days', '50-Year Limited', 'Tặng Gói Bảo hiểm Mưa Bão & Mái Nhà'],
                ['Standing-Seam Kynar Coated Metal Roof System', 21500, '4 Days', 'Lifetime Transferable', 'Chống Bão Cấp 5 & Giảm Phí HO-5'],
                ['Velux Solar-Powered Fresh Air Skylight Twin Pack', 3200, '1 Day', '10-Year No-Leak Seal', 'Bảo hành Kính Cường lực Chống Vỡ'],
                ['Seamless 6-Inch Aluminum Gutters & Micromesh Guards', 1850, '1 Day', '20-Year Clog-Free', 'Ngăn Thấm Móng & Tường Ngoài'],
                ['James Hardie Fiber-Cement Siding Reskin (1,800 sf)', 14200, '4 Days', '30-Year ColorPlus', 'Kháng Cháy & Mối mọt Chuẩn Mỹ'],
                ['Emergency Storm Tarp & Ridge Cap Wind Repair', 650, '2 Hours', '2-Year Storm Seal', 'Hỗ trợ Hồ sơ Bảo hiểm Thiên tai'],
                ['Attic Radiant Barrier & Solar Ridge Vent Package', 1650, '5 Hours', '15-Year Performance', 'Giảm Nhiệt Mái Hè & Hóa đơn Điện'],
                ['Brick Chimney Tuckpointing & Stainless Crown Cap', 1980, '1 Day', '15-Year Masonry', 'Chống Thấm Khói & Nước Mưa'],
                ['Commercial TPO Flat Roof Silicone Membrane Coat', 7800, '2 Days', '15-Year Ponding Seal', 'Chứng nhận Phản xạ Nhiệt EnergyStar'],
            ],
            'Solar & Battery' => [
                ['10.4 kW Monocrystalline Black-on-Black Solar Array', 22400, '2–3 Days', '25-Year Output', 'Tặng Bảo hiểm Vỡ Tấm Pin Thiên tai'],
                ['Dual 27 kWh Whole-Home LFP Battery Backup Wall', 18900, '1 Day', '10-Year 80% Retention', 'Đảm bảo Điện Dự phòng Y tế Gia đình'],
                ['Solar Array Critter Guard & High-Purity Wash', 490, '3 Hours', '5-Year Mesh Guard', 'Tăng 18% Hiệu suất Sạc Nắng'],
                ['Enphase IQ8 Microinverter Grid-Forming Upgrade', 3900, '1 Day', '25-Year Microinverter', 'Kèm Theo dõi Sản lượng Trực tuyến'],
                ['Solar Pergola Canopy with Integrated Bifacial Glass', 13500, '3 Days', '25-Year Structural', 'Tăng Giá trị Bất động sản Mỹ'],
                ['EV-to-Home Bidirectional Backup Integration', 4400, '1 Day', '5-Year Gateway', 'Chuyển mạch Tự động Trong 16ms'],
                ['NEM 3.0 Load-Shifting & Utility Bill Optimization', 350, '2 Hours', 'Audit Report', 'Cam kết Tiết kiệm Điện Tối đa'],
                ['Off-Grid Guest Casita 4.8 kW Solar Kit', 9200, '2 Days', '15-Year Kit', 'Độc lập Năng lượng Cho Nhà phụ'],
                ['Rapid-Shutdown Fireman Switch Compliance Upgrade', 1150, '4 Hours', '10-Year NEC 690.12', 'Đạt Chuẩn An toàn PCCC & Bảo hiểm'],
            ],
            'Smart Home & Security' => [
                ['UniFi / Axis 8-Camera 4K PoE NightVision Perimeter', 3600, '1 Day', '5-Year NVR & Cams', 'Giảm 8% Bảo hiểm An ninh Tài sản'],
                ['Lutron HomeWorks Motorized Linen Shading (6 Win)', 5200, '1 Day', '8-Year Motor', 'Tự động Điều tiết Nắng & Riêng tư'],
                ['Enterprise Multi-Gigabit Wi-Fi 7 & Fiber Wiring', 1890, '1 Day', '5-Year Signal SLA', 'Phủ Sóng 100% Biệt Thự 6,000+ sq.ft.'],
                ['Biometric Titanium Smart Lock & Video Intercom Kit', 980, '3 Hours', '3-Year Hardware', 'Kiểm soát Ra vào Từ xa Cho Gia đình'],
                ['Sonos Architectural In-Ceiling Dolby Atmos (6 Rooms)', 4900, '1–2 Days', '5-Year Amp & Driver', 'Âm thanh Vòm Ẩn Trần Cao cấp'],
                ['Whole-Home Matter Hub & Voice Privacy Bridge', 1250, '4 Hours', '3-Year Support', 'Điều khiển Cục bộ Không phụ thuộc Cloud'],
                ['Automated Driveway Gate & License-Plate Camera', 4750, '2 Days', '5-Year Operator', 'Bảo vệ Riêng tư Chuẩn Villa Mỹ'],
                ['Leak, Freeze & Glass-Break Sensor 24-Point Mesh', 1120, '4 Hours', '5-Year Battery', 'Cảnh báo Tức thì Kèm Bảo hiểm Tài sản'],
                ['Home Theater 4K Laser Projector & Acoustic Wall', 11900, '3 Days', '5-Year Calibration', 'Kèm Gói Bảo hiểm Thiết bị Giải trí'],
            ],
            'Kitchen & Bath Remodel' => [
                ['Calacatta Quartz Waterfall Island & Under-Mount Sink', 6900, '2 Days', '15-Year Stain Seal', 'Nâng Hạng Giá trị Định giá Nhà ở'],
                ['Custom Rift-Cut White Oak Kitchen Cabinetry', 18500, '5–7 Days', 'Lifetime Blum Hinges', 'Tặng Kiểm định An toàn Khí & Điện Bếp'],
                ['Primary Spa Wet-Room Conversion & Curbless Glass', 14800, '6 Days', '15-Year Schluter Seal', 'Chống Thấm Tuyệt đối Chuẩn Khách sạn 5*'],
                ['Nuheat Programmable Radiant Heated Marble Floor', 3400, '2 Days', '25-Year Heating Wire', 'An toàn Điện GFCI Có Bảo hiểm'],
                ['Smart Steam Sauna & Aromatherapy Shower Suite', 7200, '3 Days', '10-Year Generator', 'Kèm Tặng Gói Khám Sức khỏe BHYT'],
                ['Artisan Zellige Tile Backsplash & Brass Pot Filler', 2950, '2 Days', '10-Year Grout Seal', 'Chống Ẩm Mốc Vùng Bếp Lửa'],
                ['Double Floating Vanity with Backlit Anti-Fog Mirrors', 4300, '2 Days', '5-Year LED & Wood', 'Thiết kế Tinh giản Chuẩn ServiceTitan Pro'],
                ['Butler Pantry Wine Column & Espresso Plumbing Prep', 5400, '3 Days', '10-Year Cabinetry', 'Kèm Bộ Lọc Nước RO Tinh khiết'],
                ['Acoustic Soundproof Powder Room Renovation', 6200, '4 Days', '10-Year Fit & Finish', 'Bảo hành Kết cấu Tường & Van Nước'],
            ],
            'Flooring & Carpentry' => [
                ['Wide-Plank European White Oak Engineered Hardwood', 11200, '3–4 Days', '30-Year Structural', 'Tặng Bảo hiểm Ngập Sàn Gỗ 12 Tháng'],
                ['Dustless Hardwood Sanding & Bona Traffic HD Seal', 3800, '2 Days', '10-Year Commercial', 'Sơn Gốc Nước Không Độc hại Cho Trẻ nhỏ'],
                ['Large-Format 48x48 Italian Porcelain Slab Install', 8400, '3 Days', '20-Year Crack-Free', 'Kèm Lớp Màng Chống Nứt Nền Bê tông'],
                ['Floating White Oak Staircase & Glass Balustrade', 15600, '5 Days', 'Lifetime Structural', 'Đạt Chuẩn An toàn Lan can IRC Mỹ'],
                ['Custom Built-In Library Millwork & Hidden Door', 7900, '4 Days', '15-Year Joinery', 'Thi công Gỗ Tự nhiên Chứng chỉ FSC'],
                ['Acoustic Cedar Coffered Ceiling & Beam Trim', 5600, '3 Days', '15-Year Carpentry', 'Cách âm Phòng Khách & Phòng Ngủ Master'],
                ['Polyaspartic 1-Day Metallic Epoxy Garage Floor (3-Car)', 3250, '1 Day', '15-Year Hot-Tire', 'Chống Dầu Mỡ & Trơn trượt Tuyệt đối'],
                ['Custom Walk-In Dressing Room Closet System', 6800, '2–3 Days', 'Lifetime Hardware', 'Đèn LED Cảm biến Tự động Ngăn kéo'],
                ['Subfloor Leveling, Moisture Vapor Barrier & Sound Mat', 2400, '1 Day', '20-Year Subfloor', 'Ngăn Ẩm Ngầm Từ Nền Móng'],
            ],
            'Pool, Patio & Landscape' => [
                ['Saltwater Pool Pentair IntelliCenter Automation', 3950, '1 Day', '5-Year Salt Cell', 'Tự động Cân bằng pH & Tiết kiệm Bơm'],
                ['Travertine Pool Coping & Non-Slip Deck Resurface', 9400, '3–4 Days', '15-Year Freeze-Thaw', 'Bề mặt Mát chân Dưới Nắng Mùa hè'],
                ['Outdoor Stainless Kitchen, Grill & Pizza Oven Pavilion', 16500, '5 Days', '15-Year Stone & Gas', 'Tặng Bảo hiểm An toàn Lửa Ngoài trời'],
                ['Motorized Louvered Aluminum Bioclimatic Pergola', 12900, '3 Days', '15-Year 120mph Wind', 'Cảm biến Mưa Tự đóng Cánh Chớp'],
                ['Rachio Smart 12-Zone Drip Irrigation & Soil Sensors', 2650, '1 Day', '5-Year Valves', 'Tiết kiệm Tới 45% Nước Tưới Sân vườn'],
                ['Resort Baja Shelf, PebbleTec Plaster & LED Bubblers', 11800, '4 Days', '15-Year Finish', 'Nâng tầm Sân vườn Biệt thự Nghỉ dưỡng'],
                ['Architectural Corten Fire Feature & Sunken Seating', 6400, '2–3 Days', '10-Year Burner', 'Van Ngắt An toàn Gas Tự động'],
                ['Synthetic K9 Putting Green & Drainage Base (800 sf)', 5900, '2 Days', '15-Year UV Turf', 'Thoát nước Nhanh 30 Inch/Giờ'],
                ['Mature Olive & Cypress Privacy Hedge Planting', 4800, '1–2 Days', '1-Year Root Warranty', 'Thiết kế Cảnh quan Chuẩn Biệt thự'],
            ],
            'Inspection & Waterproofing' => [
                ['Pre-Purchase 200-Point Luxury Home & Drone Roof Audit', 790, '4 Hours', 'Certified Report', 'Hồ sơ Thẩm định Giá trị Mua Biệt thự'],
                ['FLIR Thermal Imaging & Subsurface Moisture Survey', 490, '2 Hours', 'Digital Map PDF', 'Phát hiện Sớm Rò rỉ Trước Khi Ẩm Mốc'],
                ['Basement Interior French Drain & Vapor Barrier', 6800, '2–3 Days', 'Lifetime Dry Basement', 'Bảo hiểm Chống Ngập Tầng Hầm Vượt trội'],
                ['20-Mil Crawlspace Encapsulation & Dehumidifier', 4900, '1–2 Days', '25-Year Liner', 'Loại bỏ Hơi ẩm & Bảo vệ Sàn Nhà'],
                ['EPA Radon Mitigation Sub-Slab Depressurization', 1650, '5 Hours', '5-Year < 2.0 pCi/L', 'Bảo vệ Sức khỏe Phổi Cho Cả Gia đình'],
                ['Helical Pier Foundation Stabilization (4 Piers)', 9200, '2 Days', 'Lifetime Transferable', 'Bảo hành Kết cấu Móng Chịu tải'],
                ['Carbon-Fiber Bowed Wall Structural Reinforcement', 3600, '1 Day', '25-Year Structural', 'Giữ Nguyên Bề mặt Sơn Sạch sẽ'],
                ['Air-Blower Door & Duct Leakage Energy Rating', 420, '3 Hours', 'HERS Index Cert', 'Giảm Hóa đơn Điều hòa Hàng tháng'],
                ['Termite, Mold Air-Spore & Drinking Water Lab Panel', 560, '2 Hours', '48h Lab Results', 'Kèm Bảo vệ Sức khỏe Gia đình'],
            ],
            'Appliances & Cleaning' => [
                ['Sub-Zero & Wolf Built-In Kitchen Full Calibration', 640, '3 Hours', '1-Year Precision', 'Bảo vệ Thiết bị Bếp Hạng Sang'],
                ['Complete HVAC Air Duct & Dryer Vent Fire Cleaning', 590, '3 Hours', '2-Year Lint-Free', 'Giảm Nguy cơ Hỏa hoạn & Dị ứng'],
                ['Travertine, Marble & Granite Diamond Honing & Seal', 1850, '1 Day', '5-Year Etch Guard', 'Khôi phục Độ bóng Tự nhiên Mặt Đá'],
                ['Fine Upholstery, Wool Rug & Drapery Steam Care', 480, '3 Hours', 'Zero-Residue Safe', 'An toàn Cho Trẻ nhỏ & Thú cưng'],
                ['Post-Renovation Fine Particulate & Window Detailing', 950, '1 Day', 'White-Glove Signoff', 'Sạch Bụi Mịn Chuẩn Bàn giao Biệt thự'],
                ['Commercial Kitchen Range Hood & Make-Up Air Clean', 780, '4 Hours', 'NFPA-96 Cert', 'Chứng nhận Vệ sinh An toàn Cháy'],
                ['Solar Roof & 3-Story Deionized Water Window Wash', 520, '3 Hours', 'Streak-Free 30-Day', 'Kính Trong suốt Không Đốm Khoáng'],
                ['Paver Driveway High-PSI Hot Wash & Polymeric Sand', 890, '4 Hours', '3-Year Weed Lock', 'Chống Rêu Trơn trượt Lối xe'],
                ['White-Glove Estate Seasonal Deep Turnover Care', 1290, '1 Day', 'Concierge Guarantee', 'Phù hợp Chủ Biệt thự Nghỉ dưỡng'],
            ],
            'Storm & Restoration' => [
                ['24/7 Rapid Water Extraction & Psychrometric Drying', 2850, '3 Days', 'IICRC S500 Cert', 'Xuất Hồ sơ Bảo hiểm Xactimate® Trực tiếp'],
                ['Emergency Roof Tarp, Window Board-Up & Power', 980, '2 Hours', 'Storm Stabilized', 'Ưu tiên Khấu trừ Trực tiếp Bảo hiểm'],
                ['Certified Mold HEPA Containment & Spore Clearance', 3600, '3 Days', 'IICRC S520 Clear', 'Kèm Kiểm tra Không khí & Sức khỏe'],
                ['Fire Soot Decontamination & Hydroxyl Odor Removal', 5400, '4–5 Days', 'Zero-Smoke Cert', 'Khử mùi An toàn Không Hóa chất Độc'],
                ['Sewage & Biohazard OSHA Decontamination Protocol', 2400, '1–2 Days', 'OSHA Log Verified', 'Khử khuẩn Toàn diện Đạt chuẩn Y tế'],
                ['Hardwood Injectidry Negative-Pressure Floor Rescue', 1950, '4 Days', 'Save-the-Floor Spec', 'Cứu Sàn Gỗ Quý Tránh Thay mới Tốn kém'],
                ['Hurricane Impact Window & Storm Shutter Retrofit', 9800, '2–3 Days', 'Miami-Dade HVHZ', 'Giảm Tới 25% Phí Bảo hiểm Bão Lũ'],
                ['Whole-Property Pack-Out, Climate Vault & Inventory', 4200, '2 Days', 'Photo-Barcoded', 'Bảo hiểm 100% Tài sản Lưu kho'],
                ['Large-Loss Desiccant Drying Rig & Generator (7d)', 11500, '7 Days', '24/7 Monitored', 'Dành cho Dinh thự & Cao ốc Thương mại'],
                ['Insurance Adjuster Joint Walkthrough & Scope Defense', 450, '3 Hours', 'Full Carrier Packet', 'Tối đa hóa Quyền lợi Bồi thường Khách hàng'],
            ],
        ];

        $out = [];
        $idx = 1;
        foreach ($specs as $cat => $items) {
            foreach ($items as $row) {
                $sku = sprintf('HP-%03d', $idx);
                $img = sprintf('services/srv_%03d.jpg', $idx);
                $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $row[0]), '-')) . '-' . $idx;
                $out[] = [
                    'id' => $idx,
                    'sku' => $sku,
                    'slug' => $slug,
                    'title' => $row[0],
                    'category' => $cat,
                    'price_usd' => (float)$row[1],
                    'duration_label' => $row[2],
                    'warranty_label' => $row[3],
                    'bonus_insurance' => $row[4],
                    'image' => $img,
                    'summary' => "Kỹ thuật viên @servpro.com khảo sát hiện trường, thi công trọn gói {$row[0]} (thời gian dự kiến {$row[2]}), chạy kiểm định thông số & bàn giao chứng từ {$row[3]}. Quà tặng: {$row[4]}.",
                ];
                $idx++;
            }
        }
        return $cached = $out;
    }

    public static function insurancePlans(): array
    {
        return [
            [
                'code' => 'HLT-FAM-PPO',
                'name' => 'HOMEPRO Family Health PPO Platinum',
                'pillar' => 'health',
                'monthly_usd' => 385,
                'coverage_cap' => '$2,500,000 / năm',
                'deductible' => '$500 / năm',
                'free_bonus' => 'Tặng 2 lần Bảo dưỡng HVAC & Lọc khí HEPA miễn phí/năm + Khám tổng quát từ xa 24/7',
                'image' => 'insurance/ins_01.jpg',
                'features' => ['Bảo hiểm Y tế Gia đình toàn Mỹ PPO Network (không cần giấy chuyển viện)', 'Chi trả 90% nội trú, phẫu thuật & cấp cứu 24/7', 'Đã bao gồm Nha khoa (Dental) & Nhãn khoa (Vision) tiêu chuẩn', 'Tặng kèm bảo vệ tai nạn sinh hoạt trong nhà'],
            ],
            [
                'code' => 'HLT-EXEC-HSA',
                'name' => 'Executive Health Shield + Wellness HSA',
                'pillar' => 'health',
                'monthly_usd' => 260,
                'coverage_cap' => '$1,500,000 / năm',
                'deductible' => '$1,500 / năm',
                'free_bonus' => 'Tặng Kiểm tra Radon, Chất lượng nước uống & Dị ứng nấm mốc tại nhà hàng năm',
                'image' => 'insurance/ins_02.jpg',
                'features' => ['Tài khoản tiết kiệm y tế miễn thuế HSA tích lũy trọn đời', 'Tầm soát tim mạch & ung thư chuyên sâu hàng năm', 'Hỗ trợ y tá tại gia sau phẫu thuật tối đa 30 ngày', 'Tích hợp thẻ ưu đãi giảm 15% mọi dịch vụ nhà ở HomePro'],
            ],
            [
                'code' => 'HLT-SENIOR-GOLD',
                'name' => 'Senior Safe-Home Health & Mobility Care',
                'pillar' => 'health',
                'monthly_usd' => 310,
                'coverage_cap' => '$1,800,000 / năm',
                'deductible' => '$750 / năm',
                'free_bonus' => 'Miễn phí lắp tay vịn an toàn phòng tắm, cảm biến té ngã & đèn hành lang tự động',
                'image' => 'insurance/ins_03.jpg',
                'features' => ['Chăm sóc y tế tại nhà & vật lý trị liệu định kỳ', 'Bảo hiểm thuốc kê đơn bậc 1–4 không giới hạn', 'Đường dây bác sĩ gia đình tiếng Việt / tiếng Anh 24/7', 'Tặng gói bảo vệ điện & chống trượt nền đá'],
            ],
            [
                'code' => 'PRP-HO5-PREM',
                'name' => 'Homeowners HO-5 Open-Perils Asset Shield',
                'pillar' => 'property',
                'monthly_usd' => 195,
                'coverage_cap' => '$1,500,000 Công trình + $600K Nội thất',
                'deductible' => '$1,000',
                'free_bonus' => 'Tặng Van khóa nước thông minh Flo ($1,150) khi ký 12 tháng + Khám BHYT Tai nạn Gia chủ',
                'image' => 'insurance/ins_04.jpg',
                'features' => ['Bảo hiểm mọi rủi ro (Open-Perils) cho nhà ở & biệt thự Mỹ', 'Chi trả 100% chi phí thay thế mới (Replacement Cost), không khấu hao', 'Bao gồm thiệt hại hỏa hoạn, vỡ ống nước, gió lốc & trộm cắp', 'Hỗ trợ tiền thuê khách sạn/biệt thự tạm tối đa 24 tháng khi sửa chữa'],
            ],
            [
                'code' => 'PRP-LUX-UMBRELLA',
                'name' => 'Luxury Villa $5M Umbrella & Art Fine Shield',
                'pillar' => 'property',
                'monthly_usd' => 290,
                'coverage_cap' => '$5,000,000 Trách nhiệm & Mỹ thuật',
                'deductible' => '$0 Trách nhiệm',
                'free_bonus' => 'Tặng 100% Gói Kiểm định Camera Nhiệt FLIR + Bảo trì Hồ bơi & Cổng an ninh hàng quý',
                'image' => 'insurance/ins_05.jpg',
                'features' => ['Bảo vệ tài sản sưu tầm, rượu vang, đồng hồ & tranh nghệ thuật trong biệt thự', 'Bảo hiểm trách nhiệm dân sự khách mời, hồ bơi & sân vườn lên tới $5M', 'Bồi thường mất mát an ninh mạng Smart Home', 'Chuyên viên giám định riêng xử lý bồi thường trong 24 giờ'],
            ],
            [
                'code' => 'PRP-FLOOD-CAT',
                'name' => 'Coastal Hurricane & Flood Parametric Cover',
                'pillar' => 'property',
                'monthly_usd' => 165,
                'coverage_cap' => '$750,000 Công trình + $250K Nội thất',
                'deductible' => '$1,500',
                'free_bonus' => 'Tặng Bộ Pin Dự phòng Khẩn cấp + Ưu tiên Đội xe Ứng cứu Bão Lụt CAT 2 giờ',
                'image' => 'insurance/ins_06.jpg',
                'features' => ['Bồi thường lũ lụt, nước dâng bão & tràn tầng hầm vượt chuẩn NFIP', 'Giải ngân tạm ứng khẩn cấp $15,000 trong vòng 48 giờ sau bão', 'Chi trả chi phí hút nước S500 & sấy sàn gỗ Injectidry', 'Không giới hạn số lần kích hoạt đội cứu hộ khẩn cấp'],
            ],
            [
                'code' => 'WRT-PLATINUM',
                'name' => 'Whole-Home Systems & Appliance Warranty Pro',
                'pillar' => 'warranty',
                'monthly_usd' => 79,
                'coverage_cap' => '$50,000 / năm',
                'deductible' => '$75 / lần gọi thợ',
                'free_bonus' => 'Miễn phí 100% Gói BHYT Bảo vệ Sức khỏe Cơ bản cho 2 thành viên hoặc Giảm 20% Shop',
                'image' => 'insurance/ins_07.jpg',
                'features' => ['Bảo hành sửa chữa/thay mới HVAC, Tủ lạnh Sub-Zero, Bếp Wolf, Máy giặt, Bình nóng lạnh', 'Bảo hành đường ống điện nước & máy bơm hồ bơi', 'Cam kết thợ @servpro.com có mặt trong 4 giờ nếu mất điều hòa/nước nóng', 'Chuyển nhượng miễn phí khi bán nhà'],
            ],
            [
                'code' => 'FIN-BUNDLE-VIP',
                'name' => 'All-In-One Family Health + Villa Asset + Warranty',
                'pillar' => 'health',
                'monthly_usd' => 495,
                'coverage_cap' => '$3,000,000 Y tế + $2,000,000 Nhà ở',
                'deductible' => '$500 / sự cố',
                'free_bonus' => 'Nâng hạng trực tiếp Khách hàng VIP (Cấp mã PIN riêng) + Tài trợ $2,500 nâng cấp Smart Home',
                'image' => 'insurance/ins_08.jpg',
                'features' => ['Hợp nhất 3 lớp bảo vệ: Sức khỏe Y tế PPO + Tài sản Nhà ở HO-5 + Bảo hành Hệ thống', 'Tiết kiệm $164/tháng so với mua lẻ từng hợp đồng', 'Hồ sơ y tế & chứng từ bồi thường tích hợp ngay trong Customer Dashboard', 'Đội kỹ thuật riêng ưu tiên xử lý 24/7 toàn nước Mỹ'],
            ],
        ];
    }

    public static function villas(): array
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $raw = [
            ['Beverly Hills Trousdale Limestone Estate', 'Beverly Hills, CA 90210', 6850000, 6, 7.5, 7420, 125000, 5.25, 'Biệt thự đá vôi kiến trúc đương đại tầm nhìn toàn cảnh Los Angeles với hồ bơi vô cực nước mặn và hầm rượu 1,200 chai.'],
            ['Malibu Carbon Beach Glass Pavilion', 'Malibu, CA 90265', 8400000, 5, 6.0, 5890, 150000, 5.15, 'Dinh thự mặt biển thiết kế kính toàn phần chịu bão cấp 5, sân hiên gỗ tếch hướng Thái Bình Dương và hệ thống năng lượng mặt trời Tesla.'],
            ['Austin Westlake Hills Architectural Compound', 'Austin, TX 78746', 3950000, 5, 5.5, 5400, 75000, 5.45, 'Khu compound sang trọng giữa đồi cây sồi Texas, trang bị hệ thống điều hòa đa vùng HEPA, phòng chiếu phim Dolby Atmos và bếp ngoài trời.'],
            ['Miami Beach Venetian Islands Waterfront Villa', 'Miami Beach, FL 33139', 7200000, 6, 7.0, 6650, 130000, 5.35, 'Biệt thự ven vịnh Biscayne có cầu tàu du thuyền 70 ft, cửa kính chống bão HVHZ và hệ thống kiểm soát độ ẩm toàn nhà.'],
            ['Scottsdale Silverleaf Desert Modern Villa', 'Scottsdale, AZ 85255', 4650000, 5, 6.0, 6100, 85000, 5.30, 'Kiến trúc sa mạc hiện đại với hồ bơi resort Baja Shelf, sảnh đá travertine tự nhiên và giếng trời Velux thông minh.'],
            ['Aspen Red Mountain Timber & Stone Chalet', 'Aspen, CO 81611', 9100000, 6, 7.0, 6900, 160000, 5.20, 'Biệt thự núi tuyết gỗ tuyết tùng và đá tự nhiên, tích hợp sưởi sàn toàn khu, phòng xông hơi tuyết tùng và đường trượt tuyết riêng.'],
            ['East Hampton Sagaponack Modern Barn Estate', 'East Hampton, NY 11962', 6250000, 6, 6.5, 6300, 110000, 5.35, 'Biệt thự vùng Hamptons rộng 2.4 mẫu Anh, nhà khách riêng 2 phòng ngủ, sân tennis và hệ thống tưới thông minh Rachio.'],
            ['Seattle Mercer Island Lakefront Residence', 'Mercer Island, WA 98040', 4850000, 5, 5.0, 5150, 90000, 5.40, 'Dinh thự hướng hồ Washington với cầu gỗ riêng, pin mặt trời 14kW + 2 pin lưu trữ LFP và hầm thư viện gỗ óc chó.'],
            ['Nashville Belle Meade Classic Limestone Manor', 'Nashville, TN 37205', 3750000, 5, 5.5, 5600, 70000, 5.49, 'Dinh thự phong cách điền trang Tennessee có hàng rào an ninh tự động, nhà để xe 4 chỗ sàn Epoxy và phòng thử rượu.'],
            ['Greenwich Conyers Farm Stone Estate', 'Greenwich, CT 06831', 5900000, 6, 7.0, 7100, 105000, 5.29, 'Tọa lạc tại cộng đồng khép kín hàng đầu bờ Đông, hoàn thiện nội thất đá cẩm thạch Ý và máy phát điện dự phòng Generac 36kW.'],
            ['Naples Port Royal Canal Luxury Villa', 'Naples, FL 34102', 7650000, 5, 6.5, 6240, 140000, 5.25, 'Biệt thự kênh đào Port Royal tiếp giáp vịnh Mexico, trang bị mái kim loại Kynar chống bão và bến du thuyền có mái che.'],
            ['Lake Tahoe Incline Village Pine Sanctuary', 'Incline Village, NV 89451', 5300000, 5, 5.5, 5480, 95000, 5.35, 'Biệt thự ven hồ Tahoe với tầm nhìn núi tuyết, bếp Wolf & Sub-Zero Pro48 và gói bảo vệ BHYT + Tài sản HomePro trọn gói 3 năm.'],
        ];

        $roomNames = [
            'Phòng khách Trung tâm & Lò sưởi Đá tự nhiên',
            'Phòng bếp Đảo Đá Cẩm thạch Calacatta & Bếp Wolf',
            'Phòng ngủ Master Suite & Ban công Toàn cảnh',
            'Phòng tắm Spa Đá Marble & Bồn tắm Độc lập',
            'Hồ bơi Vô cực, Sân hiên & Khu Giải trí Gia đình',
        ];

        $out = [];
        foreach ($raw as $idx => $v) {
            $num = $idx + 1;
            $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $v[0]), '-'));
            $rooms = [];
            for ($r = 1; $r <= 5; $r++) {
                $rooms[] = [
                    'name' => $roomNames[$r - 1],
                    'image' => sprintf('villas/villa_%02d_r%d.jpg', $num, $r),
                    'spec' => match ($r) {
                        1 => 'Trần cao 14ft, kính cách âm 3 lớp, sưởi sàn & điều khiển ánh sáng Lutron',
                        2 => 'Tủ lạnh âm Sub-Zero, bếp gas 8 họng Wolf, máy rửa bát kép & lọc nước RO',
                        3 => 'Tủ thay đồ Walk-in gỗ óc chó, rèm motor tự động & cảm biến chất lượng không khí',
                        4 => 'Vòi sen nhiệt độ số, xông hơi ướt aromatherapy & đá tự nhiên chống trơn',
                        5 => 'Hồ bơi muối tự động cân bằng pH, loa âm trần Sonos Atmos & bếp nướng ngoài trời',
                    },
                ];
            }
            $out[] = [
                'id' => $num,
                'slug' => $slug,
                'title' => $v[0],
                'city_state' => $v[1],
                'price_usd' => (float)$v[2],
                'beds' => $v[3],
                'baths' => $v[4],
                'sqft' => $v[5],
                'sponsorship_grant_usd' => (float)$v[6],
                'apr_rate' => (float)$v[7],
                'ext_image' => sprintf('villas/villa_%02d_ext.jpg', $num),
                'rooms' => $rooms,
                'included_perks' => [
                    'Tặng kèm 2 Năm Bảo hiểm Tài sản HO-5 & Umbrella $5M',
                    'Tặng kèm 1 Năm Bảo hiểm Y tế Gia đình PPO Platinum cho chủ sở hữu',
                    'Gói Bảo trì Smart Home, HVAC & Hồ bơi HomePro White-Glove 24 tháng',
                    'Tài trợ trực tiếp $' . number_format($v[6]) . ' phí đóng hồ sơ (Closing Cost) & Lãi suất ưu đãi ' . $v[7] . '% APR',
                ],
                'summary' => $v[8],
            ];
        }
        return $cached = $out;
    }

    public static function financingPackages(): array
    {
        return [
            [
                'code' => 'FNC-GRANT-HOME',
                'name' => 'Gói Tài trợ Nâng cấp & Lắp đặt Nhà ở 0% Lãi suất (18 Tháng)',
                'badge' => 'DỊCH VỤ NHÀ Ở & NĂNG LƯỢNG',
                'amount' => 'Tối đa $50,000',
                'apr' => '0% APR trong 18 tháng đầu',
                'benefit' => 'Tài trợ 100% chi phí thay mái nhà, HVAC, Solar & sửa chữa khẩn cấp, trả góp linh hoạt kèm Bảo hiểm Thiết bị.',
            ],
            [
                'code' => 'FNC-JUMBO-VILLA',
                'name' => 'Gói Tín dụng Biệt thự Mỹ Jumbo Elite & Hỗ trợ Lãi suất 5.15%',
                'badge' => 'BIỆT THỰ CAO CẤP MỸ',
                'amount' => '$1,500,000 – $12,000,000',
                'apr' => '5.15% Cố định 30 năm',
                'benefit' => 'HomePro tài trợ trực tiếp $70,000–$160,000 phí chuyển nhượng, bao gồm kiểm định công trình 200 điểm miễn phí.',
            ],
            [
                'code' => 'FNC-HEALTH-SHIELD',
                'name' => 'Quỹ Tài trợ BHYT Gia đình & Chăm sóc An cư Miễn Phí (Bundled)',
                'badge' => 'QUYỀN LỢI KÉP Y TẾ + NHÀ Ở',
                'amount' => 'Giảm 25%–100% Phí BHYT năm đầu',
                'apr' => 'Miễn phí Khi Mua Biệt thự / Gói VIP',
                'benefit' => 'Khách hàng ký hợp đồng dịch vụ từ $2,500 hoặc mua Biệt thự được tặng trực tiếp Gói Bảo hiểm Y tế & Tài sản.',
            ],
        ];
    }

    public static function menuVideos(): array
    {
        return [
            ['id' => 'services', 'tab' => '01. Dịch vụ Nhà ở (12 Ngành)', 'title' => '12 Nhóm Dịch vụ Kỹ thuật Chuẩn Hoa Kỳ', 'desc' => 'Từ HVAC, Điện nước, Mái nhà, Solar tới Bể bơi & Phục hồi bão lụt thực địa.', 'video' => 'menu_01_services.mp4', 'gif' => 'demo_shop_cart.gif', 'href' => '/shop'],
            ['id' => 'shop', 'tab' => '02. Cửa hàng 112+ Dịch vụ', 'title' => 'Đặt mua Trực tuyến 112+ Hạng mục & Tặng BHYT', 'desc' => 'Lọc giá minh bạch bằng USD, tự động áp giảm giá VIP và tặng gói bảo hiểm theo giá trị giỏ hàng.', 'video' => 'menu_02_shop112.mp4', 'gif' => 'demo_shop_cart.gif', 'href' => '/shop'],
            ['id' => 'insurance', 'tab' => '03. Bảo hiểm Y tế & Tài sản', 'title' => 'Bảo hiểm Y tế Gia đình PPO & Tài sản HO-5', 'desc' => 'Hợp nhất Bảo hiểm Y tế, Bảo hiểm Nhà ở, Ngập lụt & Bảo hành Thiết bị trọn đời.', 'video' => 'menu_03_insurance.mp4', 'gif' => 'demo_insurance_bundle.gif', 'href' => '/insurance'],
            ['id' => 'villas', 'tab' => '04. Biệt thự Mỹ & Nội thất', 'title' => '12 Biệt thự Mỹ Kèm Chi tiết 5 Phòng Nội thất', 'desc' => 'Xem từng không gian phòng khách, bếp, phòng ngủ Master, hồ bơi & quyền lợi đi kèm.', 'video' => 'menu_04_villas.mp4', 'gif' => 'demo_villa_tour.gif', 'href' => '/villas'],
            ['id' => 'financing', 'tab' => '05. Tài trợ & Lãi suất Ưu đãi', 'title' => 'Gói Tài trợ Closing Cost & Trả góp 0% Lãi suất', 'desc' => 'Ước tính khoản vay và khoản tài trợ trực tiếp lên đến $160,000 từ HOMEPRO®.', 'video' => 'menu_05_financing.mp4', 'gif' => 'demo_gmail_letter.gif', 'href' => '/financing'],
            ['id' => 'operations', 'tab' => '06. Điều hành & Chấm công Camera', 'title' => 'Hệ thống Camera Chấm công Nhân viên & Chat Điều phối', 'desc' => 'Chấm công Camera trực tiếp dành riêng cho Nhân viên, Chat + Giao việc & Gửi thư Gmail từ Admin.', 'video' => 'menu_06_operations.mp4', 'gif' => 'demo_live_chat_dispatch.gif', 'href' => '/login'],
        ];
    }
}
