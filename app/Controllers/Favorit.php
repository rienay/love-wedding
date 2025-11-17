<?php namespace App\Controllers;

use App\Models\FavoritModel;

class Favorit extends BaseController
{
    public function toggle()
    {
        $userId = user()->id;
        $vendorId = $this->request->getPost('vendor_id');
        $favorit = (new FavoritModel())->where(['user_id' => $userId, 'vendor_id' => $vendorId])->first();
        if ($favorit) {
            (new FavoritModel())->delete($favorit['id']);
        } else {
            (new FavoritModel())->save(['user_id' => $userId, 'vendor_id' => $vendorId]);
        }
        return redirect()->back();
    }
}