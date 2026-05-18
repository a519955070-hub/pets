<?php
namespace app\common\service;

use think\Cache;
use think\Db;

class DashboardService
{
    public function getDashboardData()
    {
        return Cache::remember('dashboard:data', function () {
            $goods = Db::table('t_goods')
                ->field('goods_name,goods_price')
                ->select();

            return [
                'total'      => Db::table('t_goods')->count(),
                'today'      => Db::table('t_goods')->whereTime('creat_time', 'today')->count(),
                'avg_price'  => round(Db::table('t_goods')->avg('goods_price'), 1),
                'pets_total' => Db::table('t_pets')->count(),
                'user_total' => Db::table('t_user')->count(),
                'order_total'=> Db::table('t_order')->count(),
                'goods'      => $goods,
            ];
        }, 60);
    }

    public function getGoodsSummary()
    {
        return Cache::remember('dashboard:goods:summary', function () {
            return [
                'total'     => Db::table('t_goods')->count(),
                'today'     => Db::table('t_goods')->whereTime('creat_time', 'today')->count(),
                'avg_price' => round(Db::table('t_goods')->avg('goods_price'), 1),
            ];
        }, 60);
    }

    public function getGoodsChartData()
    {
        return Cache::remember('dashboard:goods:charts', function () {
            $goods = Db::table('t_goods')->select();

            $ranges = [
                '0-50'    => Db::table('t_goods')->where('goods_price', '<', 50)->count(),
                '50-100'  => Db::table('t_goods')->where('goods_price', '>=', 50)->where('goods_price', '<', 100)->count(),
                '100-200' => Db::table('t_goods')->where('goods_price', '>=', 100)->where('goods_price', '<', 200)->count(),
                '200+'    => Db::table('t_goods')->where('goods_price', '>=', 200)->count(),
            ];

            // 先构造近 6 个月时间轴，再用单次 GROUP BY 查询回填。
            $monthly = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = date('Y-m', strtotime("-{$i} months"));
                $monthly[$month] = 0;
            }
            $startMonth = array_keys($monthly)[0];
            $monthlyRows = Db::table('t_goods')
                ->field("DATE_FORMAT(creat_time, '%Y-%m') AS month, COUNT(*) AS total")
                ->where('creat_time', '>=', $startMonth . '-01 00:00:00')
                ->group("DATE_FORMAT(creat_time, '%Y-%m')")
                ->select();
            foreach ($monthlyRows as $row) {
                if (isset($monthly[$row['month']])) {
                    $monthly[$row['month']] = (int) $row['total'];
                }
            }

            return [
                'goods'     => $goods,
                'ranges'    => json_encode($ranges),
                'monthly'   => json_encode($monthly),
                'max_price' => Db::table('t_goods')->max('goods_price'),
                'min_price' => Db::table('t_goods')->min('goods_price'),
                'avg_price' => round(Db::table('t_goods')->avg('goods_price'), 2),
                'total'     => Db::table('t_goods')->count(),
            ];
        }, 60);
    }

    public function getPetsSummary()
    {
        return Cache::remember('dashboard:pets:summary', function () {
            return [
                'total'     => Db::table('t_pets')->count(),
                'avg_price' => round(Db::table('t_pets')->avg('pets_price'), 1),
            ];
        }, 60);
    }

    public function getUserSummary()
    {
        return Cache::remember('dashboard:user:summary', function () {
            return [
                'total'       => Db::table('t_user')->count(),
                'today'       => Db::table('t_user')->whereTime('creat_time', 'today')->count(),
                'avg_balance' => round(Db::table('t_user')->avg('user_balance'), 2),
            ];
        }, 60);
    }

    public function getDoctorSummary()
    {
        return Cache::remember('dashboard:doctor:summary', function () {
            return [
                'total' => Db::table('t_doctor')->count(),
            ];
        }, 60);
    }

    public function getLowStockGoods($threshold = 50)
    {
        return Cache::remember('dashboard:goods:low_stock', function () use ($threshold) {
            return Db::table('t_goods')->where('goods_price', '<', $threshold)->count();
        }, 60);
    }
}
