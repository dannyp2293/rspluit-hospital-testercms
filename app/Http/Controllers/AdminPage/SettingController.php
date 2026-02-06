<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\SettingMetaSeo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function listMetaSeo()
    {
        $settingMetaSeo = SettingMetaSeo::select('meta_description', 'canonical_url',
                                    'open_graph_title', 'open_graph_description',
                                    'open_graph_image', 'open_graph_url', 'open_graph_type', 'last_updated_by')
                            ->first();

        return view('adminpage.setting.meta-seo.index', ['settingMetaSeo' => $settingMetaSeo]);
    }

    public function editMetaSeo()
    {
        $settingMetaSeo = SettingMetaSeo::select('meta_description', 'canonical_url',
                                    'open_graph_title', 'open_graph_description',
                                    'open_graph_image', 'open_graph_url', 'open_graph_type', 'last_updated_by')
                            ->first();

        return view('adminpage.setting.meta-seo.edit', ['settingMetaSeo' => $settingMetaSeo]);
    }

    public function updateMetaSeo(Request $request)
    {
        $request->validate([
            'meta_description' => 'required'
        ]);

        $settingMetaSeo = SettingMetaSeo::first();
        $settingMetaSeo->update([
            'meta_description' => $request->meta_description,
            'canonical_url' => $request->canonical_url,
            'open_graph_title' => $request->open_graph_title,
            'open_graph_description' => $request->open_graph_description,
            'open_graph_image' => $request->open_graph_image,
            'open_graph_url' => $request->open_graph_url,
            'open_graph_type' => $request->open_graph_type,
            'last_updated_by' => Auth::user()->id
        ]);

        return redirect()->route('settings.meta-seo.index')->with('success', 'Update meta seo success!');
    }
}
