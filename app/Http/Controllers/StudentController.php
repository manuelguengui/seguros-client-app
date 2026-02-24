<?php

namespace App\Http\Controllers;

use App\Http\Requests\SignupValidation;
use App\Models\Access_level;
use App\Models\Course;
use App\Models\Course_user;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    protected $user = [];
    protected $courses = [];


    public function __construct()
    {
        $this->courses = Course::all(["id", "course"]);
    }


    // protected $user;
    public function index()
    {
        $this->user = User::whereHas("access_level", function ($query) {
            $query->where("id", config("Const.ESTUDENTE"));
        })->select(["users.name"])->get();

        return view("admin.student.students");
    }



    public function create(Request $request)
    {

        return view("admin.student.create", ["user" => $request]);
    }


    public function next(SignupValidation $request)
    {

        $request->Validated();


        $dado = [
            "user" => $request,
            "courses" => $this->courses,
        ];


        return view("admin.student.create_next", $dado);
    }


    /**
     * 
     * Cadastrar o aluno em uma determinado curso
     */
    public function store(Request $request)
    {
        $pathPhoto = null;
        $pathPDF = null;
        // cadastrar o aluno na tabela de users e student

        if ($request->file("photo")) {
            $pathPhoto = Storage::disk("public")->putFileAs("user", $request->file("photo"), time() . ".png");
        }
        if ($request->file("doc_pdf")) {
            $pathPDF = Storage::disk("public")->putFileAs("user/doc", $request->file("doc_pdf"), time() . ".pdf");
        }
        // dd($request->doc);

        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "photo" => $pathPhoto,
            "tel" => $request->tel,
            "tel_secondary" => $request->tel_secondary,
            "doc_ident" => $request->doc,
            "doc_validate" => $request->validatedoc,
            "doc_identPDF" => $pathPDF,
            "naturalness" => $request->naturalness,
            "province" => $request->province,
            "born" => $request->born,
            "gendle" => $request->gendle,
            "marrystate" => $request->marrystate,
            "height" => $request->height,
            "location" => $request->location
        ]);

        if ($user) {
            $enrol = Course_user::create([
                "user_id" => $user->id,
                "course_id" => $request->course,
                "shift" => $user->shift,
                "date" => $user->date,
                "payment_method" => $user->payment_method,
                "description" => $user->description,
            ]);
        }
    }
}
