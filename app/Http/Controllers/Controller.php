<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Dinerito API",
 *     version="1.0.0",
 *     description="API for managing incomes, expenses, categories, users, and statistics.",
 *     @OA\Contact(
 *         name="Dinerito API Support"
 *     )
 * )
 * @OA\Server(
 *     url="/api",
 *     description="API Server"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Token",
 *     description="Laravel Sanctum authentication token"
 * )
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 * @OA\Schema(
 *     schema="Category",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Salary"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 * @OA\Schema(
 *     schema="Movement",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="user_id", type="integer", example=1),
 *     @OA\Property(property="category_id", type="integer", example=1),
 *     @OA\Property(property="title", type="string", example="Salary December"),
 *     @OA\Property(property="type", type="string", enum={"income", "expense"}, example="income"),
 *     @OA\Property(property="amount", type="number", format="float", example=1200.00),
 *     @OA\Property(property="date", type="string", format="date", example="2024-12-01"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time"),
 *     @OA\Property(property="category", ref="#/components/schemas/Category")
 * )
 * @OA\Schema(
 *     schema="Statistics",
 *     type="object",
 *     @OA\Property(property="income", type="number", format="float", example=1200.00),
 *     @OA\Property(property="expense", type="number", format="float", example=500.00),
 *     @OA\Property(property="balance", type="number", format="float", example=700.00),
 *     @OA\Property(property="movements", type="array", @OA\Items(ref="#/components/schemas/Movement"))
 * )
 * @OA\Schema(
 *     schema="ValidationError",
 *     type="object",
 *     @OA\Property(property="message", type="string", example="The given data was invalid."),
 *     @OA\Property(property="errors", type="object")
 * )
 */
abstract class Controller
{
    //
}
