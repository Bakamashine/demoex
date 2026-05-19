<?php

namespace Controller;

use Repository\SubjectRepository;
use Traits\Redirect;

class SubjectController extends Controller
{
    public function delete(int $id): void
    {
        SubjectRepository::Create()->Delete($id);
        Redirect::DefaultRedirect();
    }

    public function edit(int $id)
    {
        $result = SubjectRepository::Create()->First($id);
        if ($result) return $result;
        throw new \Exception("Subject not found!");
    }

    public function update(int $id, string $name, string $mark, int $session, mixed $endAssessment = null): void
    {
        SubjectRepository::Create()->Update($id, $name, $mark, $session, $endAssessment);
        Redirect::DefaultRedirect();
    }


    public function store(string $name, string $mark): void
    {
        SubjectRepository::Create()->Store($name, $mark);
        Redirect::DefaultRedirect();
    }

}
