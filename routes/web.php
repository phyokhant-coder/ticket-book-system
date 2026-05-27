<?php

use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/portal', [UserController::class, 'portal'])->name('user.portal');

Route::get('/admin/login', [AdminPanelController::class, 'loginPage'])->name('admin.login.page');
Route::post('/admin/login', [AdminPanelController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminPanelController::class, 'logout'])->name('admin.logout');
Route::get('/admin', [AdminPanelController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/events', [AdminPanelController::class, 'events'])->name('admin.events');
Route::get('/admin/tickets', [AdminPanelController::class, 'tickets'])->name('admin.tickets');
Route::get('/admin/tickets/{ticket}/payment-proof', [TicketController::class, 'paymentProof'])->name('admin.tickets.payment-proof');
Route::post('/admin/tickets/{ticket}/confirm', [TicketController::class, 'confirmPayment'])->name('admin.tickets.confirm');
Route::post('/admin/tickets/{ticket}/reject', [TicketController::class, 'rejectPayment'])->name('admin.tickets.reject');

Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::post('/events/{event}/tickets', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/tickets/{ticket}/confirmation', [TicketController::class, 'confirmation'])->name('tickets.confirmation');
Route::get('/tickets/{ticket}/qr', [TicketController::class, 'qr'])->name('tickets.qr');
Route::get('/payments/qr/{method}', [TicketController::class, 'paymentQr'])->name('payments.qr');
