<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * @OA\Tag(
 *     name="Statistics",
 *     description="API Endpoints for viewing daily, monthly, and yearly statistics"
 * )
 */
class StatisticsController extends Controller
{
    /**
     * @OA\Get(
     *     path="/statistics/daily",
     *     tags={"Statistics"},
     *     summary="Get daily statistics",
     *     @OA\Parameter(
     *         name="date",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string", format="date", example="2024-12-01")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Daily statistics",
     *         @OA\JsonContent(
     *             @OA\Property(property="income", type="number", format="float", example=1200.00),
     *             @OA\Property(property="expense", type="number", format="float", example=500.00),
     *             @OA\Property(property="balance", type="number", format="float", example=700.00),
     *             @OA\Property(property="movements", type="array", @OA\Items(ref="#/components/schemas/Movement"))
     *         )
     *     )
     * )
     */
    public function daily(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $userId = Auth::id();
        $movements = Movement::where('user_id', $userId)
            ->whereDate('date', $date)
            ->get();
        return $this->summarize($movements);
    }

    /**
     * @OA\Get(
     *     path="/statistics/monthly",
     *     tags={"Statistics"},
     *     summary="Get monthly statistics",
     *     @OA\Parameter(
     *         name="month",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="integer", example=12)
     *     ),
     *     @OA\Parameter(
     *         name="year",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="integer", example=2024)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Monthly statistics",
     *         @OA\JsonContent(
     *             @OA\Property(property="income", type="number", format="float", example=1520.00),
     *             @OA\Property(property="expense", type="number", format="float", example=680.00),
     *             @OA\Property(property="balance", type="number", format="float", example=840.00),
     *             @OA\Property(property="movements", type="array", @OA\Items(ref="#/components/schemas/Movement"))
     *         )
     *     )
     * )
     */
    public function monthly(Request $request)
    {
        $month = $request->input('month', Carbon::today()->month);
        $year = $request->input('year', Carbon::today()->year);
        $userId = Auth::id();
        $movements = Movement::where('user_id', $userId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();
        return $this->summarize($movements);
    }

    /**
     * @OA\Get(
     *     path="/statistics/yearly",
     *     tags={"Statistics"},
     *     summary="Get yearly statistics",
     *     @OA\Parameter(
     *         name="year",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="integer", example=2024)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Yearly statistics",
     *         @OA\JsonContent(
     *             @OA\Property(property="income", type="number", format="float", example=1520.00),
     *             @OA\Property(property="expense", type="number", format="float", example=680.00),
     *             @OA\Property(property="balance", type="number", format="float", example=840.00),
     *             @OA\Property(property="movements", type="array", @OA\Items(ref="#/components/schemas/Movement"))
     *         )
     *     )
     * )
     */
    public function yearly(Request $request)
    {
        $year = $request->input('year', Carbon::today()->year);
        $userId = Auth::id();
        $movements = Movement::where('user_id', $userId)
            ->whereYear('date', $year)
            ->get();
        return $this->summarize($movements);
    }

    private function summarize($movements)
    {
        $income = $movements->where('type', 'income')->sum('amount');
        $expense = $movements->where('type', 'expense')->sum('amount');
        $balance = $income - $expense;
        return [
            'income' => $income,
            'expense' => $expense,
            'balance' => $balance,
            'movements' => $movements,
        ];
    }
}
