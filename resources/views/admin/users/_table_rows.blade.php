@forelse($users as $user)
<tr class="hover:bg-gray-50">
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center">
            <div class="flex-shrink-0 h-10 w-10 bg-gray-200 rounded-full flex items-center justify-center">
                <span class="text-gray-600 font-medium">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
            </div>
            <div class="ml-4">
                <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                <div class="text-sm text-gray-500">{{ $user->email }}</div>
            </div>
        </div>
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        <x-role-badge :role="$user->role" size="sm" />
        @if($user->role === 'admin_state' && $user->state)
        <div class="text-xs text-purple-600 mt-1">{{ $user->state->name }}</div>
        @endif
        @if($user->role === 'admin_district' && $user->district)
        <div class="text-xs text-indigo-600 mt-1">{{ $user->district->name }}</div>
        @endif
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 py-1 text-xs font-medium rounded-full 
            @if($user->status === 'active') bg-green-100 text-green-800
            @elseif($user->status === 'pending') bg-yellow-100 text-yellow-800
            @elseif($user->status === 'suspended') bg-red-100 text-red-800
            @else bg-gray-100 text-gray-800 @endif">
            {{ ucfirst($user->status) }}
        </span>
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
        {{ $user->created_at->format('M d, Y') }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
        <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
        <a href="{{ route('admin.users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
        @if($user->id !== auth()->id() && !(auth()->user()->isPartner() && $user->isSuperAdmin()))
        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
        </form>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No users found.</td>
</tr>
@endforelse
