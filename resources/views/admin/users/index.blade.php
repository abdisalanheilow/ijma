<x-admin-layout>
    @php $isRTL = app()->getLocale() === 'ar'; @endphp
    <x-slot name="title">{{ $isRTL ? 'إدارة المستخدمين' : 'Manage Users' }}</x-slot>
    <x-slot name="subtitle">{{ $isRTL ? 'إدارة أدوار وصلاحيات المستخدمين' : 'Manage users roles and permissions' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('admin.users.create') }}" class="flex items-center gap-2 px-6 py-3 text-white rounded-2xl font-bold hover:scale-105 transition-all shadow-lg" style="background-color: #16A34A; box-shadow: 0 10px 15px -3px rgba(22, 163, 74, 0.3), 0 4px 6px -2px rgba(22, 163, 74, 0.1);">
            <i data-lucide="user-plus" class="w-5 h-5"></i>
            <span>{{ $isRTL ? 'إضافة مستخدم جديد' : 'Add New User' }}</span>
        </a>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl font-bold flex items-center gap-3">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-8 py-5 text-sm font-black text-slate-400 uppercase tracking-widest">{{ $isRTL ? 'المستخدم' : 'User' }}</th>
                        <th class="px-8 py-5 text-sm font-black text-slate-400 uppercase tracking-widest">{{ $isRTL ? 'البريد الإلكتروني' : 'Email' }}</th>
                        <th class="px-8 py-5 text-sm font-black text-slate-400 uppercase tracking-widest">{{ $isRTL ? 'الدور' : 'Role' }}</th>
                        <th class="px-8 py-5 text-sm font-black text-slate-400 uppercase tracking-widest text-center">{{ $isRTL ? 'الإجراءات' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($users as $user)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 font-black">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="font-black text-[#0F172A]">{{ $user->name }}</div>
                            </div>
                        </td>
                        <td class="px-8 py-6 font-bold text-slate-500">{{ $user->email }}</td>
                        <td class="px-8 py-6">
                            @forelse($user->roles as $role)
                                @php
                                    $color = match($role->name) {
                                        'super-admin' => 'bg-green-50 text-green-700 border border-green-200',
                                        'manager'     => 'bg-blue-50 text-blue-700 border border-blue-200',
                                        'member'      => 'bg-purple-50 text-purple-700 border border-purple-200',
                                        default       => 'bg-slate-100 text-slate-600 border border-slate-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 {{ $color }} rounded-full text-xs font-black uppercase">
                                    <i data-lucide="shield" class="w-3 h-3"></i>
                                    {{ $role->name }}
                                </span>
                            @empty
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-500 border border-red-200 rounded-full text-xs font-black">
                                    <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                    No Role
                                </span>
                            @endforelse
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                    <i data-lucide="edit-3" class="w-5 h-5"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
