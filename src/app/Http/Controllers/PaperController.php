<?php

namespace App\Http\Controllers;

use App\Http\Applications\PaperApplication;
use App\Http\Validators\PaperValidator;
use App\Repositories\PaperRepository;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Throwable;

class PaperController extends Controller
{
    private PaperValidator $paperValidator;

    private PaperApplication $paperApplication;

    public function __construct(
        PaperValidator $paperValidator,
        PaperApplication $paperApplication
    )
    {
        $this->paperValidator = $paperValidator;
        $this->paperApplication = $paperApplication;
    }

    public function htmlNew(Request $request)
    {
        return Inertia::render(
            'Paper/Html/Edit',
            [
                
            ]
        );
    }

    public function htmlEdit(Request $request)
    {
        $paper = $this->paperApplication->findLatestPaper($request->route('paper_id'));
        return Inertia::render(
            'Paper/Html/Edit',
            [
                'paper' => $paper,
            ]
        );
    }

    public function htmlCreate(Request $request)
    {
        $validator = $this->paperValidator->htmlCreateValidation($request);
        if ($validator->fails()) {
            $this->badFlash('登録に失敗しました。入力内容を確認してください。');
            return redirect()
                ->back()// 👈 直前の画面へ
                ->withInput()// 👈 投げた値の保持
                ->withErrors($validator);// 👈 エラーメッセージの保持
        }
        DB::beginTransaction();
        try {
            $paper = $this->paperApplication->handleCreateHtml(
                Auth::user()->id,
                $request->get('title'),
                $request->get('editor_content'),
            );
            DB::commit();
        } catch (Throwable $t) {
            DB::rollBack();
            Log::error($t);
            $this->serverErrorFlash();
            return back();
        }

        $this->goodFlash('新規に登録しました。');
        
        return Redirect::route('paper.html.edit', [
            'paper_id' => $paper->id,
        ]);
    }

    public function htmlUpdate(Request $request)
    {
        $paper_id = $request->get('paper_id');
        $paper = $this->paperApplication->findLatestPaper($paper_id);
        if (!$paper) {
            abort(404);
        }
        $validator = $this->paperValidator->htmlUpdateValidation($request);
        if ($validator->fails()) {
            $this->badFlash('更新に失敗しました。入力内容を確認してください。');
            return redirect()
                ->back()// 👈 直前の画面へ
                ->withInput()// 👈 投げた値の保持
                ->withErrors($validator);// 👈 エラーメッセージの保持
        }
        DB::beginTransaction();
        try {
            $paper = $this->paperApplication->handleUpdateHtml(
                $paper_id,
                Auth::user()->id,
                $request->get('title'),
                $request->get('editor_content'),
            );
            DB::commit();
        } catch (Throwable $t) {
            DB::rollBack();
            Log::error($t);
            $this->serverErrorFlash();
            return back();
        }
        if ($paper === null) {
            $this->goodFlash('変更点がないため更新しませんでした。');
        } else {
            $this->goodFlash('更新に成功しました。バージョンが変更されました。');
        }
        return Redirect::route('paper.html.edit', [
            'paper_id' => $paper_id,
        ]);
    }

    public function htmlUploadImageUrl(Request $request)
    {
        $validator = $this->paperValidator->uploadImageUrlValidation($request);
        if ($validator->fails()) {
            return response()->json(
                [
                    'messages' => $validator->errors()->get('image_url'),
                ],
                \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
        $image_url = $request->get('image_url');
        return response()->json([
            'image_url' => $image_url
        ]);
    }

    public function htmlUploadImageFile(Request $request)
    {
        $validator = $this->paperValidator->uploadImageFileValidation($request);
        if ($validator->fails()) {
            return response()->json(
                [
                    'messages' => $validator->errors()->get('image_file'),
                ],
                \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
        $image_url = $this->paperApplication->handleUploadImageFile(
            $request->file('image_file'),
            $request->user()
        );
        return response()->json([
            'image_url' => $image_url
        ]);
    }
}
