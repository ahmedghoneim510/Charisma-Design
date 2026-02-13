<?php

namespace App\Http\Controllers\Dashboard;

use App\Datatables\ContactUsDatatable;
use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use App\Traits\ApiResponseDashboard;
use Spatie\Permission\Middleware\PermissionMiddleware;

class ContactUsController extends Controller
{
    use ApiResponseDashboard;

    protected string $datatable = ContactUsDatatable::class;
    protected string $routeName = 'admin.contactUs';

    protected string $viewPath = 'dashboard.contact-us.list';
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('contact-us,web')),
        ];
    }

    public function index()
    {
        return $this->datatable::create($this->routeName)
            ->render($this->viewPath);
    }
    public function destroy(ContactUs $contactUs)
    {
        $contactUs->delete();
        return $contactUs->delete();
    }
    public function edit($id)
    {
        $contactUs = ContactUs::find($id);
        return view('dashboard.contact-us.edit', compact('contactUs'));
    }
    public function update(Request $request,$id)
    {
        $contactUs = ContactUs::find($id);
        $contactUs->update([
            'status' => $request->status,
            'solved_by' => auth()->user()->name,
        ]);
        return redirect()->route('admin.contactUs.index')
            ->with(['success' => __('Item updated successfully')]);    }

}
