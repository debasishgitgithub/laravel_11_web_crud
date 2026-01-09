@extends("layout.layout")

@section("title", "Blog")

@section("content")
    <div>
        <div class="container">
            <a href="{{ route("blog.create") }}" class="create-blog-button">Create New Blog</a>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blogs as $blog)
                        <tr>
                            <td>{{ $blog->id }}</td>
                            <td>{{ $blog->title }}</td>
                            <td>{{ $blog->description }}</td>
                            <td>{{ $blog->created_at }}</td>
                            <td class="action-buttons">
                                <a href="{{ route("blog.show", $blog->id) }}" class="action-link view-link">View</a>
                                <a href="{{ route("blog.edit", $blog->id) }}" class="action-link edit-link">Edit</a>
                                <form action="{{ route("blog.destroy", $blog->id) }}" method="post" style="display:inline;">
                                    @csrf
                                    @method("DELETE") <!-- HTML form method spoofing to support DELETE request -->
                                    <button class="action-link delete-link" onclick="return confirm('Are you sure you want to delete this blog?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $blogs->links() }}
            </div>
        </div>
    </div>
@endsection