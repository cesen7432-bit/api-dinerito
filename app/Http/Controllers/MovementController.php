<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Movement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * @OA\Tag(
 *     name="Movements",
 *     description="API Endpoints for managing movements (incomes and expenses)"
 * )
 */
class MovementController extends Controller
{
    use AuthorizesRequests;
    /**
     * @OA\Get(
     *     path="/movements",
     *     tags={"Movements"},
     *     summary="List all movements for the current user",
     *     @OA\Response(
     *         response=200,
     *         description="List of movements",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Movement"))
     *     )
     * )
     */
    public function index()
    {
        return Movement::with('category')->where('user_id', Auth::id())->get();
    }

    /**
     * @OA\Post(
     *     path="/movements",
     *     tags={"Movements"},
     *     summary="Create a new movement",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"category_id","title","type","amount","date"},
     *             @OA\Property(property="category_id", type="integer", example=1),
     *             @OA\Property(property="title", type="string", example="Salary December"),
     *             @OA\Property(property="type", type="string", enum={"income","expense"}, example="income"),
     *             @OA\Property(property="amount", type="number", format="float", example=1200.00),
     *             @OA\Property(property="date", type="string", format="date", example="2024-12-01")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Movement created",
     *         @OA\JsonContent(ref="#/components/schemas/Movement")
     *     )
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric',
            'date' => 'required|date',
        ]);
        $data['user_id'] = Auth::id();
        return Movement::create($data);
    }

    /**
     * @OA\Get(
     *     path="/movements/{id}",
     *     tags={"Movements"},
     *     summary="Get a movement by ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Movement details",
     *         @OA\JsonContent(ref="#/components/schemas/Movement")
     *     )
     * )
     */
    public function show(Movement $movement)
    {
        $this->authorize('view', $movement);
        return $movement->load('category');
    }

    /**
     * @OA\Put(
     *     path="/movements/{id}",
     *     tags={"Movements"},
     *     summary="Update a movement",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="category_id", type="integer", example=2),
     *             @OA\Property(property="title", type="string", example="Supermarket"),
     *             @OA\Property(property="type", type="string", enum={"income","expense"}, example="expense"),
     *             @OA\Property(property="amount", type="number", format="float", example=180.00),
     *             @OA\Property(property="date", type="string", format="date", example="2024-12-05")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Movement updated",
     *         @OA\JsonContent(ref="#/components/schemas/Movement")
     *     )
     * )
     */
    public function update(Request $request, Movement $movement)
    {
        $this->authorize('update', $movement);
        $data = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'title' => 'sometimes|string|max:255',
            'type' => 'sometimes|in:income,expense',
            'amount' => 'sometimes|numeric',
            'date' => 'sometimes|date',
        ]);
        $movement->update($data);
        return $movement;
    }

    /**
     * @OA\Delete(
     *     path="/movements/{id}",
     *     tags={"Movements"},
     *     summary="Delete a movement",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Movement deleted"
     *     )
     * )
     */
    public function destroy(Movement $movement)
    {
        $this->authorize('delete', $movement);
        $movement->delete();
        return response()->noContent();
    }
}
