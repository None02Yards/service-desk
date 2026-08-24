<?php

namespace App\Controllers;

use App\Models\TicketModel;

class Tickets extends BaseController
{
    public function create()
    {
        return view('tickets/create');
    }

    public function store()
    {
        $model = new TicketModel();

        $ticketNumber = 'INC-' . rand(1000, 9999);

        $model->insert([
            'ticket_no'   => $ticketNumber,
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'priority'    => $this->request->getPost('priority'),
            'status'      => 'Open',
            'assigned_to' => null
        ]);

        return redirect()->to('/tickets/create');
    }
}