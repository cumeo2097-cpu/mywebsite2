<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CatalogData;

class HomeController extends Controller
{
    public function index(): void
    {
        $services = CatalogData::services();
        $villas = CatalogData::villas();
        $plans = CatalogData::insurancePlans();
        $trades = CatalogData::trades();
        $menuVideos = CatalogData::menuVideos();
        $financing = CatalogData::financingPackages();

        $this->render('home/index', [
            'title' => 'HOMEPRO® US — Dịch vụ Nhà ở, Bảo hiểm & Biệt thự Chuẩn Hoa Kỳ',
            'metaDesc' => '112+ Dịch vụ kỹ thuật nhà ở Hoa Kỳ kèm mô tả quy trình ServiceTitan, Bảo hiểm Y tế PPO & Tài sản HO-5, 12 Biệt thự Mỹ cùng Cổng điều hành Dual-Camera.',
            'services' => $services,
            'featuredServices' => array_slice($services, 0, 8),
            'villas' => $villas,
            'featuredVillas' => array_slice($villas, 0, 6),
            'plans' => $plans,
            'trades' => $trades,
            'menuVideos' => $menuVideos,
            'financing' => $financing,
            'isLivingHome' => true,
        ]);
    }

    public function services(): void
    {
        $this->render('services/index', [
            'title' => '12 Chuyên ngành Dịch vụ Nhà ở Hoa Kỳ & Quy trình Thi công | HOMEPRO®',
            'metaDesc' => 'Chi tiết những gì kỹ thuật viên HOMEPRO® thực hiện tại công trình ở 12 ngành HVAC, Plumbing, Electrical, Roofing, Solar, Smart Home và Tái thiết Bão lụt.',
            'trades' => CatalogData::trades(),
            'services' => CatalogData::services(),
        ]);
    }

    public function serviceDetail(array $params): void
    {
        $slug = (string)($params['slug'] ?? '');
        $trades = CatalogData::trades();
        $found = null;
        foreach ($trades as $tr) {
            if ($tr['slug'] === $slug) {
                $found = $tr;
                break;
            }
        }
        if ($found === null) {
            http_response_code(404);
            $this->render('errors/404', ['title' => 'Chuyên ngành Không Tồn tại | HOMEPRO®']);
            return;
        }
        $matching = array_values(array_filter(CatalogData::services(), static fn($s) => $s['category'] === $found['key']));
        $this->render('services/detail', [
            'title' => $found['key'] . ' — Quy trình & Dịch vụ | HOMEPRO® US',
            'metaDesc' => $found['tagline'],
            'trade' => $found,
            'trades' => $trades,
            'matchingServices' => $matching,
        ]);
    }

    public function insurance(): void
    {
        $this->render('insurance/index', [
            'title' => 'Health & Property Insurance | HOMEPRO® US Protection',
            'metaDesc' => 'Comprehensive US Family Health PPO, HSA, Homeowners HO-5, Flood & Villa Umbrella coverage with free HVAC and smart-home perks.',
            'plans' => CatalogData::insurancePlans(),
            'services' => CatalogData::services(),
        ]);
    }

    public function villas(): void
    {
        $this->render('villas/index', [
            'title' => 'US Luxury Villas & Residences | HOMEPRO® Real Estate',
            'metaDesc' => 'Explore 12 luxury US architectural villas with 5-room interior photo galleries, included HO-5 + Health insurance & sponsorship grants.',
            'villas' => CatalogData::villas(),
            'financing' => CatalogData::financingPackages(),
        ]);
    }

    public function villaDetail(array $params): void
    {
        $slug = (string)($params['slug'] ?? '');
        $found = null;
        foreach (CatalogData::villas() as $v) {
            if ($v['slug'] === $slug) {
                $found = $v;
                break;
            }
        }
        if ($found === null) {
            http_response_code(404);
            $this->render('errors/404', ['title' => 'Villa Not Found | HOMEPRO®']);
            return;
        }
        $this->render('villas/detail', [
            'title' => $found['title'] . ' — US Luxury Villa | HOMEPRO®',
            'metaDesc' => $found['summary'],
            'villa' => $found,
            'otherVillas' => array_slice(array_filter(CatalogData::villas(), static fn($x) => $x['slug'] !== $found['slug']), 0, 3),
        ]);
    }

    public function financing(): void
    {
        $this->render('financing/index', [
            'title' => 'Home & Villa Financing, Grants & VIP Perks | HOMEPRO®',
            'metaDesc' => '0% APR home upgrade financing, Jumbo luxury mortgage sponsorship grants up to $160,000, and bundled family health coverage.',
            'financing' => CatalogData::financingPackages(),
            'villas' => CatalogData::villas(),
        ]);
    }

    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        $urls = ['/', '/services', '/shop', '/insurance', '/villas', '/financing', '/login', '/register'];
        foreach (CatalogData::trades() as $tr) {
            $urls[] = '/services/' . $tr['slug'];
        }
        foreach (CatalogData::villas() as $v) {
            $urls[] = '/villas/' . $v['slug'];
        }
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $u) {
            echo '  <url><loc>' . e(url($u)) . "</loc><changefreq>weekly</changefreq></url>\n";
        }
        echo "</urlset>";
        exit;
    }
}
