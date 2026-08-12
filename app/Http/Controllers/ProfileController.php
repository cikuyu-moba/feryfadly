<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\InstagramPost;
use App\Services\FeedService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    /**
     * Display the public landing page.
     */
    public function index(FeedService $feedService)
    {
        $profile = Profile::firstOrCreate([
            'id' => 1
        ], [
            'name' => 'Fery Fadly Achmad',
            'title' => 'Tax Consultant & Founder of Tax Advisory Partners',
            'about_me' => 'Saya adalah seorang konsultan pajak profesional dengan pengalaman bertahun-tahun membantu wajib pajak pribadi maupun badan dalam mengoptimalkan kepatuhan pajak mereka secara legal. Sebagai founder dari Tax Advisory Partners, saya berkomitmen memberikan solusi perpajakan terbaik, transparan, dan terpercaya bagi kemajuan bisnis Anda.',
            'instagram_url' => 'https://www.instagram.com/feryfadly_achmad/',
            'company_url' => 'https://www.taxadvisory-partners.com/',
            'email' => 'feryfadly@taxadvisory-partners.com',
            'phone' => '+62 812-3456-7890',
            'office_address' => 'South Quarter, Tower A Lt. 18, Jl. R.A. Kartini No. Kav 8, Cilandak Barat, Jakarta Selatan, 12430'
        ]);

        $articles = $feedService->getLatestArticles();
        $instagramPosts = InstagramPost::take(3)->get();

        return view('index', compact('profile', 'articles', 'instagramPosts'));
    }

    /**
     * Show login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
        ])->onlyInput('email');
    }

    /**
     * Show admin dashboard.
     */
    public function dashboard()
    {
        $profile = Profile::first();
        $instagramPosts = InstagramPost::take(3)->get();

        // If there are less than 3, ensure we have exactly 3
        while ($instagramPosts->count() < 3) {
            $post = InstagramPost::create([
                'post_url' => 'https://www.instagram.com/feryfadly_achmad/',
                'image_path' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=600&q=80',
                'caption' => 'Postingan baru'
            ]);
            $instagramPosts->push($post);
        }

        return view('admin.dashboard', compact('profile', 'instagramPosts'));
    }

    /**
     * Update profile details.
     */
    public function updateProfile(Request $request)
    {
        $profile = Profile::first();

        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'about_me' => 'nullable|string',
            'instagram_url' => 'nullable|url',
            'company_url' => 'nullable|url',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'office_address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->only([
            'name', 'title', 'about_me', 'instagram_url', 'company_url', 'email', 'phone', 'office_address'
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($profile->photo_path && File::exists(public_path($profile->photo_path))) {
                File::delete(public_path($profile->photo_path));
            }

            // Save new photo
            $file = $request->file('photo');
            $filename = 'profile_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Ensure uploads directory exists
            if (!File::isDirectory(public_path('uploads'))) {
                File::makeDirectory(public_path('uploads'), 0755, true, true);
            }
            
            $file->move(public_path('uploads'), $filename);
            $data['photo_path'] = 'uploads/' . $filename;
        }

        $profile->update($data);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update manual Instagram posts.
     */
    public function updateInstagram(Request $request)
    {
        $request->validate([
            'posts' => 'required|array|min:3|max:3',
            'posts.*.id' => 'required|exists:instagram_posts,id',
            'posts.*.post_url' => 'required|url',
            'posts.*.caption' => 'nullable|string',
            'posts.*.image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $postsData = $request->input('posts');
        $files = $request->file('posts') ?? [];

        foreach ($postsData as $index => $data) {
            $post = InstagramPost::find($data['id']);
            
            $updateData = [
                'post_url' => $data['post_url'],
                'caption' => $data['caption'] ?? ''
            ];

            // Handle individual file upload for this post item
            if (isset($files[$index]['image'])) {
                // Delete old image if exists locally
                if ($post->image_path && !str_starts_with($post->image_path, 'http') && File::exists(public_path($post->image_path))) {
                    File::delete(public_path($post->image_path));
                }

                $file = $files[$index]['image'];
                $filename = 'ig_post_' . $post->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                
                if (!File::isDirectory(public_path('uploads'))) {
                    File::makeDirectory(public_path('uploads'), 0755, true, true);
                }

                $file->move(public_path('uploads'), $filename);
                $updateData['image_path'] = 'uploads/' . $filename;
            }

            $post->update($updateData);
        }

        return back()->with('success', 'Postingan Instagram berhasil diperbarui!');
    }

    /**
     * Update admin password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal harus 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini salah.'
            ]);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diperbarui!');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
