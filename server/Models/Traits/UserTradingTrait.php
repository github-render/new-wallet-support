<?php

namespace Server\Models\Traits;
 
use Carbon\Carbon;
use Server\Models\Plan;

trait UserTradingTrait
{


    public function getPnlDayAmountAttribute()
    {

        if (node_env("NODE_TRADING") === "yes") {
            $trades = $this->closed_trades()->where('updated_at', '>=', Carbon::now()->startOfDay())->get();

            $pnl = 0;

            foreach ($trades as $trade) {
                $pnl += $trade['profit'];
            }

            return $pnl;
        }
    }


    public function getPnlNetAmountAttribute()
    {
        if (node_env("NODE_TRADING") === "yes") {

            return $this->closed_trades()->sum('profit');



        }
    }

    public function getPnlNetPercentAttribute() {

        $trades = $this->closed_trades()->get();

        $totalTrades = 0;

        $winningTrades = 0;

        foreach ($trades as $trade) {

            $totalTrades++;

            if ($trade['profit'] > 0) {
                $winningTrades++;
            }
        }

        if ($totalTrades > 0) {
            $winPercentage = ($winningTrades / $totalTrades) * 100;
        } else {
            $winPercentage = 0;
        }

        return round($winPercentage, 2);
    }

    public function getTradersCountAttribute()
    {
        if (node_env("NODE_TRADING") === "yes") {
            return $this->traders()->where('status', 'Copying')->count();
        }
    }

    public function getTradingPlanAttribute($row)
    {
        if (node_env("NODE_TRADING") === "yes") {

            if ($row) {
                return $row;
            }

            $b = $this->calculated_trading_balance_deposit;

            $current_plans = Plan::where('category', 'trading')->where('price_max', '>=', $b)->get()->toArray();


            if (count($current_plans) >= 1) {
                return $current_plans[0]['title'];
            }

            $highestPlan = Plan::where('category', 'trading')->where('price_max', NULL)->first();

            if ($highestPlan) {
                return $highestPlan->title;
            }
        } 
    }



    public function getCalculatedTradingBalanceProfitAttribute()
    {
        if (node_env("NODE_TRADING") === "yes") {

            $total = 0;

            $all = $this->closed_trades()->get()->toArray();

            for ($i = 0; $i < count($all); $i++) {
                $total += $all[$i]['profit'];
            }

            return $total;
        }
    }

    public function getCalculatedTradingBalanceTotalAttribute() {
        if (node_env("NODE_TRADING") === "yes") {
            return $this->calculated_trading_balance_deposit + $this->calculated_trading_balance_profit;
        }
    }

    public function getCalculatedTradingBalanceDepositAttribute($row)
    {
        if (node_env("NODE_TRADING") === "yes") { 

            $total = 0;

            $all = $this->deposits()
                ->whereIn('account', ['trading_balance', 'trading_balance_total', 'trading_balance_deposit'])
                ->where('status', 'Confirmed')
                ->get()
                ->toArray();

            for ($i = 0; $i < count($all); $i++) {
                $total += $all[$i]['amount'];
            }

            return $total;
        }
    }



}