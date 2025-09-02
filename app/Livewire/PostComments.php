<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class PostComments extends Component
{
    use WithPagination;

    public Post $post;

    #[Rule('required|min:3|max:2000')]
    public string $comment;

    public function postComment()
    {
        if (!auth()->check()) {
            return $this->redirect(route('login'));
        }
        $this->validateOnly('comment');
        $this->post->comments()->create([
            'comment' => $this->comment,
            'user_id' => auth()->id()
        ]);
        $this->reset('comment');
    }

    #[Computed]
    public function comments()
    {
        return $this->post->comments()->published()
            ->latest()->paginate(5);
    }

    public function render()
    {
        return view('livewire.post-comments');
    }
}
