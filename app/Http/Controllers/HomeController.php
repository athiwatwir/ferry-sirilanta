<?php

namespace App\Http\Controllers;

use App\Services\AgentService;
use App\Services\UserService;

class HomeController extends Controller
{
    public function index()
    {
        $aff_id = request()->get('aff'); // user_id
        $publicKey = request()->get('ap');

        // ล้าง referral/agent เฉพาะเมื่อมีลิงก์ใหม่ — อย่าล้าง booking ทุกครั้งที่เข้าหน้าแรก
        if ($aff_id || $publicKey) {
            session()->forget('api_key');
            session()->forget('agent');
            session()->forget('aff_id');
            session()->forget('referral');
        }

        if ($aff_id) {
            $result = app(UserService::class)->getById($aff_id);

            // เข้าผ่าน aff ไม่ใช้ api_key ของ agent จากลิงก์ ap เดิม
            session()->forget('api_key');
            session()->forget('agent');
            session()->put('aff_id', $aff_id);

            if ($result['ok']) {
                $user = $result['user'];
                $aff_id = $user['id'];
                session()->put('aff_id', $aff_id);
                session()->put('referral', [
                    'source' => 'aff',
                    'aff_id' => $user['id'],
                    'name' => $user['name'] ?? null,
                    'agent_id' => $user['agent_id'] ?? null,
                    'sales_partner_id' => $user['sales_partner_id'] ?? null,
                    'agent_name' => $user['agent']['name'] ?? null,
                    'sales_partner_name' => $user['sales_partner']['name'] ?? null,
                ]);
            } else {
                // soft-fail: ยังให้จองได้ และเก็บ aff_id ไว้ส่งเข้า booking
                // (API /user/{id} อาจไม่มี user นี้ แต่ลิงก์ affiliate ยังใช้ได้)
                session()->put('referral', [
                    'source' => 'aff',
                    'aff_id' => $aff_id,
                    'name' => null,
                    'unverified' => true,
                    'message' => $result['message'] ?? 'User not found',
                    'code' => $result['code'] ?? null,
                ]);
            }
        }

        if ($publicKey) {
            $result = app(AgentService::class)->getByPublicKey($publicKey);
            if (! $result['ok']) {
                return view('pages.home.agent-not-found', [
                    'title' => 'Agent not found',
                    'message' => $result['message'] ?? 'Agent not found',
                ]);
            }

            $agent = $result['agent'];
            $apiKey = $agent['api_agent']['api_key'] ?? null;

            session()->put('agent', [
                'id' => $agent['id'],
                'name' => $agent['name'] ?? null,
            ]);

            if ($apiKey) {
                session()->put('api_key', $apiKey);
            }

            if (! session()->has('aff_id')) {
                session()->put('aff_id', $agent['id']);
            }

            if (! session()->has('referral')) {
                session()->put('referral', [
                    'source' => 'ap',
                    'aff_id' => $agent['id'],
                    'name' => $agent['name'] ?? null,
                    'agent_id' => $agent['id'],
                    'agent_name' => $agent['name'] ?? null,
                ]);
            }
        }

        if (! $aff_id && session()->has('aff_id')) {
            $aff_id = session()->get('aff_id');
        }

        return view('pages.home.index', compact('aff_id'));
    }

    public function clearReferral()
    {
        session()->forget('api_key');
        session()->forget('agent');
        session()->forget('aff_id');
        session()->forget('referral');

        return redirect()
            ->route('home.index')
            ->with('status', 'Switched back to normal booking.');
    }
}
