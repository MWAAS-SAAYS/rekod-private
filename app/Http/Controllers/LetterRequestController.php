<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LetterRequest\CodSignRequest;
use App\Http\Requests\LetterRequest\HodReviewRequest;
use App\Http\Requests\LetterRequest\StoreLetterRequestRequest;
use App\Models\LetterRequest;
use App\Models\LetterTemplate;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

final class LetterRequestController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        Gate::authorize('viewAny', LetterRequest::class);

        $user = Auth::user();
        $query = LetterRequest::query()
            ->select(['id', 'student_id', 'company_id', 'template_id', 'status', 'hod_reviewed_by', 'hod_reviewed_at', 'hod_comments', 'cod_signed_by', 'cod_signed_at', 'generated_pdf_path', 'created_at', 'updated_at'])
            ->with(['student:id,name,email,reg_no', 'company:id,name', 'template:id,name,department_id', 'hodReviewer:id,name,email', 'codSigner:id,name,email'])
            ->latest();

        $this->applyRoleFiltering($query, $user);

        if ($request->ajax()) {
            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('student_name', static fn (LetterRequest $row): string => $row->student?->name ?? '-')
                ->addColumn('student_reg_no', static fn (LetterRequest $row): string => $row->student?->reg_no ?? '-')
                ->addColumn('company_name', static fn (LetterRequest $row): string => $row->company?->name ?? '-')
                ->addColumn('template_name', static fn (LetterRequest $row): string => $row->template?->name ?? '-')
                ->editColumn('status', static fn (LetterRequest $row): string => $this->getStatusBadge($row->status))
                ->editColumn('created_at', static fn (LetterRequest $row): string => $row->created_at?->format('M d, Y H:i') ?? '-')
                ->addColumn('actions', static function (LetterRequest $row) use ($user): string {
                    return $this->buildActions($row, $user);
                })
                ->rawColumns(['status', 'actions'])
                ->make(true);
        }

        return view('letter-requests.index');
    }

    private function applyRoleFiltering(Builder $query, User $user): void
    {
        if ($user->isStudent()) {
            $query->where('student_id', $user->id);
            return;
        }
        if ($user->isUniversity() || $user->isAdmin()) {
            $lecturer = $user->lecturer;
            if ($lecturer && $lecturer->department_id) {
                $deptId = $lecturer->department_id;
                if (!$user->isAdmin()) {
                    $query->where(function (Builder $q) use ($deptId): void {
                        $q->whereHas('student.program', function (Builder $sq) use ($deptId): void {
                            $sq->where(function (Builder $sq2) use ($deptId): void {
                                $sq2->where('parent_id', $deptId)->orWhere('id', $deptId);
                            });
                        })->whereIn('status', ['hod_review', 'cod_review'])
                        ->orWhereHas('template', function (Builder $tq) use ($deptId): void {
                            $tq->where('department_id', $deptId);
                        })->whereIn('status', ['hod_review', 'cod_review']);
                    });
                }
            } elseif (!$user->isAdmin()) {
                $query->whereRaw('1 = 0');
            }
            return;
        }
        $query->whereRaw('1 = 0');
    }

    private function getStatusBadge(string $status): string
    {
        return match ($status) {
            'draft' => '<span class="badge bg-secondary">Draft</span>',
            'hod_review' => '<span class="badge bg-warning text-dark">HOD Review</span>',
            'cod_review' => '<span class="badge bg-info text-dark">CoD Review</span>',
            'signed' => '<span class="badge bg-success">Signed</span>',
            'dispatched' => '<span class="badge bg-primary">Dispatched</span>',
            default => '<span class="badge bg-light text-dark">' . ucfirst($status) . '</span>',
        };
    }

    private function buildActions(LetterRequest $row, User $user): string
    {
        $actions = [];
        if (Gate::allows('view', $row)) {
            $actions[] = sprintf('<a href="%s" class="btn btn-sm btn-outline-primary" title="View"><i class="fas fa-eye"></i></a>', route('letter-requests.show', $row->id));
        }
        if ($user->isStudent() && $row->student_id === $user->id && $row->status === 'draft') {
            $actions[] = sprintf('<button type="button" class="btn btn-sm btn-outline-success submit-hod-review" data-id="%d" title="Submit for HOD Review"><i class="fas fa-paper-plane"></i></button>', $row->id);
            $actions[] = sprintf('<a href="%s" class="btn btn-sm btn-outline-secondary" title="Edit Draft"><i class="fas fa-edit"></i></a>', route('letter-requests.edit', $row->id));
        }
        if (($user->isUniversity() || $user->isAdmin()) && Gate::allows('hodReview', $row)) {
            $actions[] = sprintf('<button type="button" class="btn btn-sm btn-outline-warning hod-review" data-id="%d" title="HOD Review"><i class="fas fa-clipboard-check"></i></button>', $row->id);
        }
        if (($user->isUniversity() || $user->isAdmin()) && Gate::allows('codSign', $row)) {
            $actions[] = sprintf('<button type="button" class="btn btn-sm btn-outline-success cod-sign" data-id="%d" title="CoD Sign"><i class="fas fa-signature"></i></button>', $row->id);
        }
        return implode(' ', $actions);
    }

    public function create(): View
    {
        Gate::authorize('draft', LetterRequest::class);
        $templates = LetterTemplate::query()->active()->with('department:id,name')->get()->map(function ($template) {
            return ['id' => $template->id, 'name' => $template->name, 'display_name' => ucwords(str_replace('_', ' ', $template->name)), 'department' => $template->department?->name ?? 'University-wide', 'variables_schema' => $template->variables_schema ?? []];
        });
        return view('letter-requests.create', compact('templates'));
    }

    public function draft(StoreLetterRequestRequest $request): JsonResponse
    {
        Gate::authorize('draft', LetterRequest::class);
        $validated = $request->validated();
        $user = Auth::user();
        $pdfPath = sprintf('letters/%d/%d.pdf', $user->id, uniqid());
        $letterRequest = LetterRequest::create(['student_id' => $user->id, 'company_id' => $validated['company_id'] ?? null, 'template_id' => $validated['template_id'], 'template_data' => $validated['template_data'], 'generated_pdf_path' => $pdfPath, 'status' => 'draft']);
        $letterRequest->load(['student', 'company', 'template', 'hodReviewer', 'codSigner']);
        return response()->json(['success' => true, 'message' => 'Draft letter request created successfully.', 'data' => $letterRequest], 201);
    }

    public function show(LetterRequest $letterRequest): View|JsonResponse
    {
        Gate::authorize('view', $letterRequest);
        $letterRequest->load(['student:id,name,email,reg_no,program_id', 'student.program:id,name,parent_id', 'student.program.parent:id,name', 'company:id,name,address,contact_email', 'template:id,name,template_body,variables_schema,department_id', 'template.department:id,name', 'hodReviewer:id,name,email', 'codSigner:id,name,email']);
        if (request()->ajax()) {
            return response()->json(['success' => true, 'data' => $letterRequest]);
        }
        return view('letter-requests.show', compact('letterRequest'));
    }

    public function submitForHodReview(LetterRequest $letterRequest): JsonResponse
    {
        Gate::authorize('submitForHodReview', $letterRequest);
        if ($letterRequest->status !== 'draft') {
            return response()->json(['success' => false, 'message' => 'Only draft letters can be submitted for HOD review.'], 422);
        }
        $letterRequest->submitForHodReview();
        $letterRequest->load(['student', 'company', 'template', 'hodReviewer', 'codSigner']);
        return response()->json(['success' => true, 'message' => 'Letter request submitted for HOD review.', 'data' => $letterRequest]);
    }

    public function hodReview(HodReviewRequest $request, LetterRequest $letterRequest): JsonResponse
    {
        Gate::authorize('hodReview', $letterRequest);
        $validated = $request->validated();
        $user = Auth::user();
        if ($validated['action'] === 'approve') {
            $letterRequest->markHodReviewed($user->id, $validated['comments'] ?? null);
            $message = 'Letter request approved and forwarded to CoD for signature.';
        } else {
            $letterRequest->update(['status' => 'draft', 'hod_reviewed_by' => $user->id, 'hod_reviewed_at' => now(), 'hod_comments' => $validated['comments']]);
            $message = 'Letter request rejected and returned to student for revision.';
        }
        $letterRequest->load(['student', 'company', 'template', 'hodReviewer', 'codSigner']);
        return response()->json(['success' => true, 'message' => $message, 'data' => $letterRequest]);
    }

    public function codSign(CodSignRequest $request, LetterRequest $letterRequest): JsonResponse
    {
        Gate::authorize('codSign', $letterRequest);
        $validated = $request->validated();
        $user = Auth::user();
        $letterRequest->markCodSigned($user->id, $validated['signature_path'] ?? null);
        $letterRequest->load(['student', 'company', 'template', 'hodReviewer', 'codSigner']);
        return response()->json(['success' => true, 'message' => 'Letter request signed by CoD successfully.', 'data' => $letterRequest]);
    }

    public function edit(LetterRequest $letterRequest): View
    {
        Gate::authorize('update', $letterRequest);
        if ($letterRequest->status !== 'draft') {
            abort(403, 'Only draft letters can be edited.');
        }
        $templates = LetterTemplate::query()->active()->with('department:id,name')->get()->map(function ($template) {
            return ['id' => $template->id, 'name' => $template->name, 'display_name' => ucwords(str_replace('_', ' ', $template->name)), 'department' => $template->department?->name ?? 'University-wide', 'variables_schema' => $template->variables_schema ?? []];
        });
        return view('letter-requests.edit', compact('letterRequest', 'templates'));
    }
}