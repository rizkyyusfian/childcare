<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RegisterChild;
use App\Models\ChildImprovment;
use App\Models\DailyHabbits;
use App\Models\Transaction;
use Illuminate\Http\Request;
use DB;
use Auth;

class RegisterChildController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $id = $request->session()->get('idUser');
        $biodataChild = DB::table('biodatachild')->where('id_biodataParent', $id)->get();

        return view('dashboards.users.registerChild', compact("biodataChild"));

    }

    public function InputForm(Request $request)
    {
        $id = $request->session()->get('idUser');

        $request->validate([
            'full_name' => ['required', 'string'],
            'brith_date' => ['required', 'date'],
            'brith_place' => ['required', 'string'],
            'gender' => ['required', 'string'],
        ]);
        DB::transaction(function () use ($request, $id) {
            $data = new RegisterChild;
            $data->id_biodataParent  = $id;
            $data->full_name = $request->get("full_name");
            $data->nickname = $request->get("nickname");
            $data->brith_date = $request->get("brith_date");
            $data->brith_place = $request->get("brith_place");
            $data->gender = $request->get("gender");
            $data->child_siblings = $request->get("child_siblings");
            $data->child_siblings_of = $request->get("child_siblings_of");
            $data->child_outside_activity = $request->get("child_outside_activity");
            $data->religion = $request->get("religion");
            $data->save();

            $hbts = new DailyHabbits;
            $hbts->id_biodataChild = $data->getKey();
            $hbts->bak = $request->get("bak");
            $hbts->bab = $request->get("bab");
            $hbts->toothBrush = $request->get("toothBrush");
            $hbts->eat = $request->get("eat");
            $hbts->drinkingMilk = $request->get("drinkingMilk");
            $hbts->crying = $request->get("crying");
            $hbts->play = $request->get("play");
            $hbts->sleep = $request->get("sleep");
            $hbts->etc = $request->get("etc");
            $hbts->save();

            $impr = new ChildImprovment;
            $impr->id_biodataChild = $data->getKey();
            $impr->prenatal = $request->get("prenatal");
            $impr->partus = $request->get("partus");
            $impr->post_natal = $request->get("post_natal");
            $impr->motoric_skill = $request->get("motoric_skill");
            $impr->language_skill = $request->get("language_skill");
            $impr->health_history = $request->get("health_history");
            $impr->save();
        });

        return redirect('/user/registerChild');
    }

    public function Entrusted(Request $request)
    {
        $date = date("Y-m-d");
        $id = $request->session()->get('idUser');

        RegisterChild::where('id_biodataParent', $id)->findOrFail($request->input('id_child'));
        $data = new Transaction;
        $data->id_biodataChild = $request->get("id_child");
        $data->date = $date;
        $data->nominal = 200000;
        $data->link_transfer = "-";
        $data->status = "Make Payment";
        $data->packet = "2 weeks";
        $data->save();

        return redirect('/user/payment?id='.$data->getKey());
    }
}
