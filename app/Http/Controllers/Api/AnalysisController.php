<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order; 
use Illuminate\Support\Facades\DB;  
use Illuminate\Http\Response;
use App\Services\AnalysisService; 
use App\Services\DecileService;
use App\Services\RFMService; 
class AnalysisController extends Controller
{
 
public function index(Request $request) 
{ 
  // // Ajax通信なのでJsonで返却する必要がある 
  // return response()->json([ 
  //   'data' => $request->startDate // 仮設定 
  // ], Response::HTTP_OK); 
     { 
        $subQuery = Order::betweenDate($request->startDate, $request->endDate); 
        if($request->type === 'perDay') 
        { 
            // 配列を受け取り変数に格納するため list() を使う 
            list($data, $labels, $totals) = AnalysisService::perDay($subQuery); 
        }
        if($request->type === 'perMonth') 
        { 
            // 配列を受け取り変数に格納するため list() を使う 
            list($data, $labels, $totals) = AnalysisService::perMonth($subQuery); 
        }
        if($request->type === 'perYear') 
        { 
            // 配列を受け取り変数に格納するため list() を使う 
            list($data, $labels, $totals) = AnalysisService::perYear($subQuery); 
        }
        if($request->type === 'decile') 
        { 
            list($data, $labels, $totals) = 
            DecileService::decile($subQuery); 
        }
        if($request->type === 'rfm') 
        { 
            list($data, $totals, $eachCount) = 
            RFMService::rfm($subQuery, $request->rfmPrms);
            return response()->json([ 
                'data' => $data, 
                'type' => $request->type, 
                'eachCount' => $eachCount, 
                'totals' => $totals, 
            ], Response::HTTP_OK);
        }
            return response()->json([
               'data' => $data
               ,'type' => $request->type 
               ,'labels' => $labels
               ,'totals' => $totals
               ],  
            Response::HTTP_OK);     
      }
}
}
