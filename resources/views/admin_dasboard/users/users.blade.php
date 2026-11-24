@extends('layouts.layout-admin-dashboard.app')

@section('title', 'Users Management')

@section('body')

<div class="admin-users-page">

    {{-- =====================================================
         PAGE HEADER
    ====================================================== --}}

    <div class="admin-page-header">

        <div>

            <span class="admin-page-label">
                USER MANAGEMENT
            </span>

            <h1>
                Users
            </h1>

            <p>
                Manage system users, their accounts and access status.
            </p>

        </div>


        <div class="admin-header-actions">

            <a href="{{route('dashboard.users.create')}}" class="admin-gold-btn">

                <i class="bi bi-person-plus"></i>

                Add User

            </a>

        </div>

    </div>



    {{-- =====================================================
         STATISTICS
    ====================================================== --}}

    <div class="row g-4 mb-4">


        {{-- TOTAL USERS --}}

        <div class="col-xl-3 col-md-6">

            <div class="admin-user-stat-card">

                <div class="admin-user-stat-icon">

                    <i class="bi bi-people-fill"></i>

                </div>

                <div>

                    <span>
                        TOTAL USERS
                    </span>

                    <h3>
                        {{$users->total()}}
                    </h3>

                    <small>
                        All registered users
                    </small>

                </div>

            </div>

        </div>



        {{-- ACTIVE --}}

        <div class="col-xl-3 col-md-6">

            <div class="admin-user-stat-card">

                <div class="admin-user-stat-icon active">

                    <i class="bi bi-person-check-fill"></i>

                </div>

                <div>

                    <span>
                        ACTIVE USERS
                    </span>

                    <h3>
                        {{$users->where('status','1')->count()}}
                    </h3>

                    <small>
                        Currently active
                    </small>

                </div>

            </div>

        </div>



        {{-- BLOCKED --}}

        <div class="col-xl-3 col-md-6">

            <div class="admin-user-stat-card">

                <div class="admin-user-stat-icon blocked">

                    <i class="bi bi-person-x-fill"></i>

                </div>

                <div>

                    <span>
                        BLOCKED USERS
                    </span>

                    <h3>
                          {{$users->where('status','0')->count()}}
                    </h3>

                    <small>
                        Access restricted
                    </small>

                </div>

            </div>

        </div>



        {{-- NEW USERS --}}

        <div class="col-xl-3 col-md-6">

            <div class="admin-user-stat-card">

                <div class="admin-user-stat-icon new">

                    <i class="bi bi-person-plus-fill"></i>

                </div>

                <div>

                    <span>
                        NEW USERS
                    </span>

                    <h3>
                        {{$latestUsers}}
                    </h3>

                    <small>
                        Registered this month
                    </small>

                </div>

            </div>

        </div>


    </div>



    {{-- =====================================================
         USERS TABLE CARD
    ====================================================== --}}

    <div class="admin-users-card">


        {{-- =================================================
             CARD HEADER
        ================================================== --}}

        <div class="admin-users-card-header">

            <div>

                <span class="admin-section-label">
                    SYSTEM USERS
                </span>

                <h4>
                    All Users
                </h4>

            </div>

            <div class="admin-users-count">

                <i class="bi bi-people"></i>

            {{$users->total()}} Users

            </div>

        </div>



        {{-- =================================================
             FILTERS
        ================================================== --}}

        <form
            action="{{route('dashboard.users.index')}}"
            method="GET"
            class="admin-users-filters"
        >


            {{-- SEARCH --}}

            <div class="admin-search-box">

                <i class="bi bi-search"></i>

                <input
                    type="text"
                    name="search"
                    placeholder="Search by name, email or phone..."
                    value="{{ request('search') }}"
                >

            </div>



            {{-- STATUS --}}

            <div class="admin-filter-group">

                <label>
                    Status
                </label>

                <select name="status">

                    <option value="">
                        All Statuses
                    </option>

                    <option value="active" 
                      {{ request('status') == 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="blocked" 
                      {{ request('status') == 'blocked' ? 'selected' : '' }}>
                        Blocked
                    </option>

                </select>

            </div>



            
        


            {{-- SORT --}}

            <div class="admin-filter-group">

                <label>
                    Sort By
                </label>

                <select name="sort" >

                    <option value="newest" 
                      {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}
                    
                    
                    >
                        Newest
                    </option>

                    <option value="oldest"  {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                        Oldest
                    </option>

                    <option value="name"   {{ request('sort') == 'name' ? 'selected' : '' }}>
                        Name
                    </option>

                </select>

            </div>



            {{-- FILTER BUTTON --}}

            <button
                type="submit"
                class="admin-filter-btn"
            >

                <i class="bi bi-funnel"></i>

                Filter

            </button>


        </form>



        {{-- =================================================
             TABLE
        ================================================== --}}

        <div class="admin-users-table-wrapper">

            <table class="admin-users-table">

                <thead>

                    <tr>

                        <th>
                            USER
                        </th>

                        <th>
                            CONTACT
                        </th>

                        <th>
                            ROLE
                        </th>

                        <th>
                            BOOKINGS
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            JOINED
                        </th>

                        <th class="text-end">
                            ACTIONS
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ( $users as $user )
                        <tr>

                        <td>

                            <div class="admin-user-info">

                                <div class="admin-user-avatar">
                                    @if ($user->image)
                                         <img
                                        src="{{ asset($user->image) }}"
                                        alt="{{$user->name}}"
                                    >
                                    @else
                                     <img
                                        src="{{ asset('assets/images/7mody&gogo.jpg') }}"
                                        alt="{{$user->name}}"
                                    >
                                        
                                    @endif
                                   

                                </div>

                                <div>

                                    <h6>
                                        {{$user->name}}
                                    </h6>

                                   

                                </div>

                            </div>

                        </td>



                        <td>

                            <div class="admin-contact-info">

                                <span>
                                    {{$user->email}}

                                    </span>

                                <small>
                                    {{$user->phone}}
                                </small>

                            </div>

                        </td>



                        <td>

                            <span class="admin-role user">
                                User
                            </span>

                        </td>



                        <td>

                            <strong class="admin-bookings-count">
                                {{$user->bookingRequests->count()}}
                            </strong>

                        </td>



                        <td>
                            @if ($user->status==1)
                                 <span class="admin-user-status active">

                                <span></span>

                                Active

                            </span>
                            @else
                                 <span class="admin-user-status noactive">

                                <span></span>

                                Blocked

                            </span>
                            @endif

                           

                        </td>



                        <td>

                            <span class="admin-date">
                               {{$user->created_at->diffForHumans()}}
                            </span>

                        </td>



                        <td>

                            <div class="admin-user-actions">

                                <a
                                    href="{{route('dashboard.users.show',$user->id)}}"
                                    class="admin-action-btn view"
                                    title="View User"
                                >

                                    <i class="bi bi-eye"></i>

                                </a>


                               


                             @if ($user->status == 1)

                        <a
                            href="{{ route('dashboard.user.echange.Status', $user->id) }}"
                            class="admin-action-btn block"
                            title="Block User"
                        >
                            <i class="bi bi-slash-circle"></i>
                        </a>

                                  @else

                        <a
                            href="{{ route('dashboard.user.echange.Status', $user->id) }}"
                            class="admin-action-btn unblock"
                            title="Unblock User"
                        >
                            <i class="bi bi-check-circle"></i>
                        </a>

                    @endif
                            </div>

                        </td>

                    </tr>
                    @empty
                        No Users 
                    @endforelse
                    

                    



                






                



                </tbody>

            </table>

        </div>



        {{-- =================================================
             PAGINATION
        ================================================== --}}

        {{$users->links()}}


    </div>

</div>

@endsection