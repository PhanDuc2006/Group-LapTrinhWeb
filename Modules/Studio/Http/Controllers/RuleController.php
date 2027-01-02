<?php

declare(strict_types=1);

namespace Modules\Studio\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Modules\Studio\Http\Requests\RuleRequest;
use Modules\Studio\Models\Rule;
use Modules\Studio\Services\RuleService;

final class RuleController
{
    public function __construct(private readonly RuleService $service)
    {
    }

    public function index(RuleRequest $request): Response
    {
        abort_unless($this->service->enabled(), 404);
        $asset = $request->query('asset');
        $headers = ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'];
        if ($asset !== null) {
            // JS/CSS cùng origin, không dùng inline script, CDN hoặc đường dẫn file từ request.
            $mime = match ($asset) {
                'js' => 'text/javascript',
                'css' => 'text/css',
                default => abort(404),
            };

            return response()->view('studio::rules', ['asset' => $asset], 200,
                $headers + ['Content-Type' => $mime.'; charset=UTF-8']);
        }

        $screen = [
            'fields' => $this->service->fields(),
            'roles' => $this->service->roles(),
            'rules' => $this->service->drafts(),
            'base' => route('modules.studio.rules.index', [], false),
            'entity' => Rule::ENTITY,
            'token' => csrf_token(),
        ];
        $standalone = !view()->exists('studio::app');
        $html = view('studio::rules', compact('screen', 'standalone'))->render();
        // Nhánh G0 có app.blade.php chỉ chứa chú thích, chưa yield nội dung.
        if (!$standalone && !str_contains($html, 'id="mf03"')) {
            $html = view('studio::rules', ['screen' => $screen, 'standalone' => true])->render();
        }

        return response($html, 200, $headers);
    }

    public function store(RuleRequest $request): JsonResponse
    {
        return $this->save($request);
    }

    public function update(RuleRequest $request, int $rule): JsonResponse
    {
        return $this->save($request, $rule);
    }

    private function save(RuleRequest $request, ?int $id = null): JsonResponse
    {
        try {
            $saved = $this->service->saveDraft($request->validated(), $id);
            return response()->json(['rule' => $saved->definition()], $id === null ? 201 : 200);
        } catch (ValidationException $error) {
            return $this->invalid($error);
        }
    }

    public function destroy(RuleRequest $request, int $rule): Response
    {
        $this->service->deleteDraft($rule);

        return response()->noContent();
    }

    public function simulate(RuleRequest $request): JsonResponse
    {
        try {
            return response()->json($this->service->simulate($request->validated()));
        } catch (ValidationException $error) {
            return $this->invalid($error, true);
        }
    }

    private function invalid(ValidationException $error, bool $simulation = false): JsonResponse
    {
        $errors = $error->errors();
        $body = [
            'message' => isset($errors['approval_route']) ? 'Tuyến duyệt bị vòng lặp' : $error->getMessage(),
            'errors' => $errors,
        ];
        if ($simulation && !isset($errors['approval_route'])) {
            $body += ['passed' => false, 'matched_rules' => [], 'missing_required_fields' => [],
                'readonly_fields' => [], 'approval_steps' => [], 'validation_errors' => $errors];
        }

        return response()->json($body, 422);
    }
}
