<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Models\Message;
use App\Models\Ticket;
use App\Http\Utils\TicketsStatus;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SupportController extends Controller
{
    public function getSupportView(DashboardRequest $req)
    {
        $tickets = $this->getTickets($req);

        return view('dashboard.support', ['tickets' => $tickets]);
    }


    public function getTicketView(DashboardRequest $req, $ticket_id)
    {
        $ticket = $this->getTicket($req, $ticket_id);
        return view('dashboard.support-ticket', ['ticket' => $ticket]);
    }


    public function getTicket(DashboardRequest $req, $ticket_id)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return Ticket::query()->where("user_id", $userId)->where('id', $ticket_id)->with('messages')->firstOrFail();
        }
    }


    public function getTickets(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            return Ticket::query()->where('user_id', $userId)->with('messages')->orderBy('time', 'DESC')->get();
        }
    }


    public function createTicket(DashboardRequest $req)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $req->validate([
                'subject' => 'required|string',
                'message' => 'required|string'
            ]);

            $ticket = new Ticket();
            $ticket->user_id = $userId;
            $ticket->subject = $req->input('subject');
            $ticket->time = time();
            $ticket->save();

            $this->createMessage($req, $ticket->id);

            return new Response(['ticket' => $ticket->id], 200);
        }
    }


    public function createMessage(DashboardRequest $req, $ticketId)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            $ticketUserId = Ticket::query()->where('id', $ticketId)->firstOrFail()->user_id;
            if ($userId != $ticketUserId) {
                return new Response([], 401);
            }

            $req->validate([
                'message' => 'required|string'
            ]);

            $message = new Message();
            $message->user_id = $userId;
            $message->ticket_id = $ticketId;
            $message->message = $req->input('message');
            $message->time = time();
            $message->is_user = true;
            $message->save();

            Ticket::query()->where('id', $ticketId)->where('user_id', $userId)->update(['status' => TicketsStatus::OPEN]);

            return new Response(['message' => $message->id], 200);
        }
    }


    public function closeTicket(DashboardRequest $req, $ticketId)
    {
        $userId = HomeController::getUserId($req);

        if ($userId == null) {
            return new Response([], 401);
        } else {
            Ticket::query()->where('id', $ticketId)->where('user_id', $userId)->update(['status' => TicketsStatus::CLOSE]);

            return new Response([], 200);
        }
    }


    //from enterprise
    public function sendQuestion(Request $req)
    {
        $req->validate([
            'email' => 'required|email|string',
            'message' => 'required|string'
        ]);

        $data = [
            'title' => "Support Question",
            'content' => $req->message,
            'phone' => null,
            'email' => null
        ];


        //send email
        Mail::send(['html' => "mails.main"], ['data' => $data], function ($message) use ($req) {
            $message->to("")->subject("Support Question");
            $message->from($req->email, $req->email);
        });

        return redirect("/enterprise");
    }
}
