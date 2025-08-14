<?php

namespace Inovector\Mixpost\Http\Controllers;

use Illuminate\Routing\Controller;
use Inovector\Mixpost\Http\Requests\StorePostCondition;
use Inovector\Mixpost\Http\Requests\UpdatePostCondition;
use Inovector\Mixpost\Models\PostCondition;

class PostConditionsController extends Controller
{
    public function store(StorePostCondition $request)
    {
        $condition = PostCondition::create($request->validated());

        return response()->json($condition);
    }

    public function update(UpdatePostCondition $request, PostCondition $condition)
    {
        $condition->update($request->validated());

        return response()->json($condition);
    }

    public function destroy(PostCondition $condition)
    {
        $condition->delete();

        return response()->noContent();
    }
}
