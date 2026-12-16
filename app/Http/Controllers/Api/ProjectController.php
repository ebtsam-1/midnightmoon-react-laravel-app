<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $user= Auth::user();

        if($user->getRoleNames()[0] == 'admin'){
            return response()->json(['records' => ProjectResource::collection(Project::with('image')->orderByDesc('id')->paginate(4))->resource]);
        }

        $projects = Project::withCount(['users as is_assigned' => function($query) use($user){
            $query->where('users.id' ,$user->id);
        }])->paginate(10);

        $projects->getCollection()->transform(function($project){
            $project->is_assigned = (bool) $project->is_assigned;
            return $project;
        });

        return response()->json(['records' => $projects]);
    }

    public function show(Project $project)
    {
        return response()->json(['record' => new ProjectResource($project)]);
    }
    public function store(StoreProjectRequest $request)
    {
        $data = $request->validated();
        $project = Project::create(Arr::except($data,['image']));
        $project->setImage($request->file('image'), 'projects');
        return response()->json([
            'message' => 'Creation process is done successfully!',
            'record' => $project,
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $data = $request->validated();
        $project->update(Arr::except($data,['image']));
        
        if(isset($data['image'])) {
            $project->setImage($request->file('image'), 'projects');
        }
        return response()->json([
            'message' => 'Updating process is done successfully!',
            'record' => $project
        ]);

    }
    public function destroy(Project $project)
    {
        $project->delete();
        return response()->json(['message' => 'Deleting process is done successfully!']);
    }

    public function assign(Project $project)
    {
        $this->authorize('assign-project', $project);
        $user = Auth::user();
        $user->projects()->attach($project->id);

        return response()->json(['message' => 'Project has been assigned to you!']);

    }
}


