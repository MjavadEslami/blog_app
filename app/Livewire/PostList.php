<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Post;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PostList extends Component
{
    use WithPagination;

    #[Url]
    public $sort = 'desc';
    #[Url(as: 's')]
    public $search = '';
    #[Url]
    public $category = '';
    #[Url]
    public $popular = false;
    #[Url]
    public $featured = false;

    public function setSort($sort)
    {
        $this->sort = ($sort === 'desc') ? 'desc' : 'asc';
    }

    public function clearFilters()
    {
        $this->reset(['search', 'category']);
        $this->resetPage();
    }

    #[On('search')]
    public function updateSearch($search)
    {
        $this->search = $search;
    }

    #[Computed]
    public function posts()
    {
        return Post::with('author', 'categories')
            ->when($this->category, function ($query) {
                $query->whereHas('categories', function ($query) {
                    $query->where('slug', $this->category);
                });
            })
            ->when($this->popular, function ($query) {
                $query->withCount('likes')
                    ->orderBy('likes_count', 'desc');

            })
            ->when($this->featured, function ($query) {
                $query->where('featured', true);
            })->where('title', 'like', "%{$this->search}%")
            ->orderBy('published_at', $this->sort)
            ->paginate(10);
    }

    #[Computed]
    public function activeCategory()
    {
        if ($this->category == null || $this->category == '') {
            return null;
        }
        return Category::where('slug', $this->category)->first();
    }

    public function render()
    {
        return view('livewire.post-list');
    }
}
