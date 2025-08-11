<?php

namespace App\Http\Controllers;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="Promo-kod API",
 *      description="Promo-kod va chegirmalar boshqaruv tizimi uchun API hujjatlar",
 *      @OA\Contact(
 *          email="support@example.com"
 *      )
 * )
 *
 * @OA\Server(
 *      url=L5_SWAGGER_CONST_HOST,
 *      description="Local server"
 * )
 */
class SwaggerController extends Controller
{
}
