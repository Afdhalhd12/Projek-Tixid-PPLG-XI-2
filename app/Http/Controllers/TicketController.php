<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketPayment;
use App\Models\Schedule;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\support\facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showSeats($scheduleId, $hourId){
        $schedule = Schedule::where('id',$scheduleId)->with('cinema')->first();
        //jika tidak ditemukan buat default nya kosong
        $hour = $schedule['hours'][$hourId] ?? '';
        $seats = Ticket::whereHas('ticketPayment', function($q){
            //whereDate : mencari data tanggal
            $q->whereDate('paid_date', now()->format('Y-m-d'));
    })->whereTime('hour', $hour)->pLuck('rows_of_seats');
    //pLuck() : mengambil satu field aja, disimpan array
    //...$seats : spread operator untuk menyebarkan array
    $seatsFormat = array_merge(...$seats);
    // dd($seatsFormat);

        return view('schedule.show-seats', compact('schedule', 'hour', 'seatsFormat'));


    }
    public function index()
    {

        $ticketActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();
        //<> : Tidak Sama Dengan
        $ticketNonActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', '<',now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();

        return view('ticket.index', compact('ticketActive', 'ticketNonActive'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'schedule_id' => 'required',
            'rows_of_seats' => 'required',
            'quantity' => 'required',
            'total_price' => 'required',
            'hour' => 'required'
        ]);

        $createData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'rows_of_seats' => $request->rows_of_seats,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'actived' => 1,
            'service_fee' => 4000 * $request->quantity,
            'hour' => $request->hour
        ]);

        //hasil dikirimkan dalam bentuk respinse json karna nanti dari sini success nyq ditangani oleh $request->ajax()
        return response()->json([
            'message' => 'Berhasil membuat data tiket',
            'data' => $createData
        ]);
    }

    public function ticketOrder($ticketId){
       $ticket = Ticket::where('id', $ticketId)->with(['schedule.cinema', 'schedule.movie'])->first();

        $promos = Promo::where('actived', 1)->get();
        return view('schedule.order', compact('ticket', 'promos'));
    }

    public function createBarcode(request $request, $ticketId){
        // Format() : eksistensi file, size() : ukuran gambar, margin() : margin luar gambar
        $barcodeKode = 'TICKET' . $ticketId . rand(1,10);
        $qrImage = QrCode::format('svg')->size(300)->margin(2)->generate($barcodeKode);
        $fileName = $barcodeKode . '.svg';
        $path = 'barcodeCodes/' . $fileName;
        // Karena file bukan dari luar (generate), memindahkannya tidak bisa dengan storeAs gunakan storage::disk
        // Pindahkan gambar ke storage public
        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $ticketId,
            'barcode' => $path,
            'status' => 'process',
            'booked_date' => now()
        ]);
        //Update total price jika menggunkan promo
        if($request->promo_id != NULL){
            $ticket = Ticket::find($ticketId);
            $promo = Promo::find($request->promo_id);
            if($promo &&  $promo['type'] == 'percent'){
                $totalPrice = $ticket['total_price'] - ($ticket['total_price'] * $promo['discount'] / 100);
            } else{
                $totalPrice = $ticket['total_price'] - $promo['discount'];
            }
            $ticket->update(['promo_id' => $request->promo_id, 'total_price' => $totalPrice]);
        }
        return response()->json(['message' => 'Berhasil membuat barcode pembayaran', 'data' => $createData]);
    }
    /**
     * Display the specified resource.
     */

    public function paymentPage($ticketId){
        $ticket = Ticket::where('id', $ticketId)->with(['promo', 'ticketPayment'])->first();
        return view('schedule.payment', compact('ticket'));
    }

    public function proofPayment($ticketId){
        $updateData = TicketPayment::where('ticket_id', $ticketId)->update([
            'paid_date' => now()
        ]);
        //arahkan ke halam tiket struk
        return redirect()->route('tickets.show', $ticketId);
    }

    public function show($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first();
        return view('schedule.ticket-receipt', compact('ticket'));
    }

    public function exportPdf($ticketId){
        // Menentukan data yang akan dikirim ke blade pdf
        //bentuk data harus array tidak collection -> toArray()
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first()->toArray();
        //menentukan nama alias variabel yang akan digunakan di blade pdf
        view()->share('ticket', $ticket);
        //menentukan blade yang akan dicetak menjadi pdf dan compact data yang digunakan
        $pdf = Pdf::loadView('schedule.pdf', $ticket);
        //unduh pdf dengan nama file tertentu
        $fileName = 'TICKET' . $ticket['id'] . '.pdf';
        return $pdf->download($fileName);
    }

    public function chartData(){
        $month = now()->format('m');
        $tickets = Ticket::whereHas('ticketPayment', function($q) use($month){
            //whereMonth : mencari berdasarkan bulan
            $q->whereMonth('booked_date', $month)->where('paid_date','<>', NULL);
        })->get()->groupBy(function($ticket){
            //hasil data berdasarkan bvulan dan sudah dibayar, dikelompokkan (groupby) berdasarkan tanggal pembelian untuk menghitung dihari itu berapa tiket yang dibeli
            return \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('Y-m-d');
        })->toArray();
        // Ambil data key/index (tanggal) untuk data label chartJs
        $labels = array_keys($tickets);
        //membuat array untuk mentimpan data jumlah pembelian tiap tanggal
        $data = [];
        foreach($tickets as $ticket){
            //simpan hasil perhitungan count() dari $ticket . $ticket berbentuk array data-data yang dibeli do tgl tertentu
            array_push($data, count($ticket));
        }
        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
        // dd($tickets);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}
