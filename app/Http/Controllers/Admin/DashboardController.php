<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Dashboard;
use Image;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index()
  {
    $detail = Dashboard::first();
    return view('admin.dashboard', compact('detail'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    abort('404');
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    //
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, $id)
  {
    $this->validate($request, $this->rules());
    $record = Dashboard::findOrFail($id);

    $formInput = $request->only($this->allowedFields());
    $formInput = $this->rejectJunkOverwrites($record, $formInput);

    if ($request->hasFile('logo')) {
      if ($record->logo)
        $this->unlinkImage($record->logo);
      list($width, $height) = getimagesize($request->file('logo')->getRealPath());
      $formInput['logo'] = $this->imageProcessing($request->file('logo'), $width, $height, 'no');
    }
    
    if ($request->hasFile('contactus_banner_image')) {
      if ($record->contactus_banner_image)
        $this->unlinkImage($record->contactus_banner_image);
      $formInput['contactus_banner_image'] = $this->imageProcessing($request->contactus_banner_image, 1920, 1080, 'no');
    }

    if ($request->hasFile('aboutus_banner_image')) {
      if ($record->aboutus_banner_image)
        $this->unlinkImage($record->aboutus_banner_image);
      $formInput['aboutus_banner_image'] = $this->imageProcessing($request->aboutus_banner_image, 1920, 1080, 'no');
    }
    if ($request->hasFile('services_banner_image')) {
      if ($record->services_banner_image)
        $this->unlinkImage($record->services_banner_image);
      $formInput['services_banner_image'] = $this->imageProcessing($request->services_banner_image, 1920, 1080, 'no');
    }
     if ($request->hasFile('products_banner_image')) {
      if ($record->products_banner_image)
        $this->unlinkImage($record->products_banner_image);
      $formInput['products_banner_image'] = $this->imageProcessing($request->products_banner_image, 1920, 1080, 'no');
    }
    if ($request->hasFile('about_us_image1')) {
      if ($record->about_us_image1)
        $this->unlinkImage($record->about_us_image1);
      $formInput['about_us_image1'] = $this->imageProcessing($request->about_us_image1, 800, 533, 'no');
    }

    if ($request->hasFile('about_us_image2')) {
      if ($record->about_us_image2)
        $this->unlinkImage($record->about_us_image2);
      $formInput['about_us_image2'] = $this->imageProcessing($request->about_us_image2, 800, 533, 'no');
    }
    if ($request->hasFile('teams_banner_image')) {
      if ($record->teams_banner_image)
        $this->unlinkImage($record->teams_banner_image);
      $formInput['teams_banner_image'] = $this->imageProcessing($request->teams_banner_image, 1920, 1080, 'no');
    }
    if ($request->hasFile('projects_banner_image')) {
      if ($record->projects_banner_image)
        $this->unlinkImage($record->projects_banner_image);
      $formInput['projects_banner_image'] = $this->imageProcessing($request->projects_banner_image, 1920, 1080, 'no');
    }

    if ($request->hasFile('resource_banner_image')) {
      if ($record->resource_banner_image)
        $this->unlinkImage($record->resource_banner_image);
      $formInput['resource_banner_image'] = $this->imageProcessing($request->resource_banner_image, 1920, 1080, 'no');
    }
    
    if ($request->hasFile('testimonials_banner_image')) {
      if ($record->testimonials_banner_image)
        $this->unlinkImage($record->testimonials_banner_image);
      $formInput['testimonials_banner_image'] = $this->imageProcessing($request->testimonials_banner_image, 1920, 1080, 'no');
    }
    if ($request->hasFile('quote_banner_image')) {
      if ($record->quote_banner_image)
        $this->unlinkImage($record->quote_banner_image);
      $formInput['quote_banner_image'] = $this->imageProcessing($request->quote_banner_image, 1920, 1080, 'no');
    }
     if ($request->hasFile('career_banner_image')) {
      if ($record->career_banner_image)
        $this->unlinkImage($record->career_banner_image);
      $formInput['career_banner_image'] = $this->imageProcessing($request->career_banner_image, 1920, 1080, 'no');
    }

 if ($request->hasFile('training_banner_image')) {
      if ($record->training_banner_image)
        $this->unlinkImage($record->training_banner_image);
      $formInput['training_banner_image'] = $this->imageProcessing($request->training_banner_image, 1920, 1080, 'no');
    }
    
     if ($request->hasFile('partners_banner_image')) {
      if ($record->partners_banner_image)
        $this->unlinkImage($record->partners_banner_image);
      $formInput['partners_banner_image'] = $this->imageProcessing($request->partners_banner_image, 1920, 1080, 'no');
    }

     if ($request->hasFile('download_banner_image')) {
      if ($record->download_banner_image)
        $this->unlinkImage($record->download_banner_image);
      $formInput['download_banner_image'] = $this->imageProcessing($request->download_banner_image, 1920, 1080, 'no');
    }
    
      if ($request->hasFile('tools_banner_image')) {
      if ($record->tools_banner_image)
        $this->unlinkImage($record->tools_banner_image);
      $formInput['tools_banner_image'] = $this->imageProcessing($request->tools_banner_image, 1920, 1080, 'no');
    }

    $changed = [];
    foreach ($formInput as $key => $value) {
      if ((string) $record->{$key} !== (string) $value) {
        $changed[] = $key;
      }
    }

    $record->update($formInput);

    Log::info('dashboard_updated', [
      'user_id' => optional($request->user())->id,
      'email' => optional($request->user())->email,
      'ip' => $request->ip(),
      'dashboard_id' => $record->id,
      'changed_fields' => $changed,
    ]);

    return redirect()->back()->with('message', 'Dashboard Edited Successfully.');

  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    //
  }

  public function rules()
  {
    $rules = [
      'site_name' => 'required',
      'logo' => 'mimes:jpg,jpeg,png,gif,webp|max:3048',
      'contactus_image' => 'mimes:jpg,jpeg,png,gif,webp|max:3048',
    ];
    return $rules;
  }

  /**
   * Only these columns may be mass-assigned from the dashboard form.
   *
   * @return array<int, string>
   */
  protected function allowedFields()
  {
    return [
      'site_name', 'description', 'notes', 'post_box', 'page_title',
      'meta_title', 'meta_description', 'meta_keyphrase', 'canonical_url', 'keyword',
      'email', 'telephone', 'mobile', 'address', 'googlemap',
      'instagram', 'facebook', 'twitter', 'linkedin', 'pinterest',
      'about_us_title', 'about_us_sub', 'about_us_description',
      'services_title', 'projects_title', 'resources_title', 'teams_title', 'testimonials_title',
      'quote_title', 'quote_sub_des', 'contact_us_title', 'contact_us_sub',
      'meta_about_title', 'meta_about_description', 'canonical_url_about',
      'meta_partners_title', 'meta_partners_description', 'canonical_url_partners',
      'meta_service_title', 'meta_service_description', 'canonical_url_service',
      'meta_product_title', 'meta_product_description', 'canonical_url_product',
      'meta_resource_title', 'meta_resource_description', 'canonical_url_resource',
      'meta_training_title', 'meta_training_description', 'canonical_url_training',
      'meta_download_title', 'meta_download_description', 'canonical_url_download',
      'meta_career_title', 'meta_career_description', 'canonical_url_career',
      'meta_contact_title', 'meta_contact_description', 'canonical_url_contact',
      'office1_name', 'office1_address', 'office1_phone', 'office1_email', 'office1_map_url',
      'office2_name', 'office2_address', 'office2_phone', 'office2_email', 'office2_map_url',
      'office3_name', 'office3_address', 'office3_phone', 'office3_email', 'office3_map_url',
    ];
  }

  /**
   * Do not replace real live content with spam/sample/placeholder strings.
   *
   * @param  \App\Models\Dashboard  $record
   * @param  array<string, mixed>  $formInput
   * @return array<string, mixed>
   */
  protected function rejectJunkOverwrites($record, array $formInput)
  {
    $protected = [
      'about_us_title', 'about_us_sub', 'about_us_description',
      'address', 'email', 'telephone', 'mobile',
      'office1_name', 'office1_address', 'office1_phone', 'office1_email',
      'office2_name', 'office2_address', 'office2_phone', 'office2_email',
      'office3_name', 'office3_address', 'office3_phone', 'office3_email',
    ];

    foreach ($protected as $field) {
      if (! array_key_exists($field, $formInput)) {
        continue;
      }
      $incoming = $formInput[$field];
      $current = $record->{$field};
      if ($this->isJunkContent($incoming) && ! $this->isJunkContent($current)) {
        unset($formInput[$field]);
      }
    }

    return $formInput;
  }

  /**
   * @param  mixed  $value
   * @return bool
   */
  protected function isJunkContent($value)
  {
    if ($value === null) {
      return true;
    }
    $text = trim(strip_tags((string) $value));
    if ($text === '') {
      return true;
    }
    $lower = mb_strtolower($text);
    $needles = [
      'sample content',
      'validation testing',
      'lorem ipsum',
      'test address',
      'placeholder',
      '+15551234567',
      '555-123',
    ];
    foreach ($needles as $needle) {
      if (strpos($lower, $needle) !== false) {
        return true;
      }
    }
    if (preg_match('/[a-z]/i', $text) && preg_match('/\b\d{8,}\b/', $text) && strpos($text, '@') === false) {
      return true;
    }

    return false;
  }

  public function imageProcessing($image, $width, $height, $otherpath)
  {

   $input['imagename'] = 'IT-Concerns'. '-' . rand() . '.webp';
        $thumbPath = public_path('images/thumbnail');
        $mainPath = public_path('images/main');
        $listingPath= public_path('images/listing');
  
        $img = Image::make($image->getRealPath())->fit($width, $height)->encode('webp', 90);
        $img->save($mainPath.'/'.$input['imagename']);
    if ($otherpath == 'yes') {
      $img->resize($width / 2, null, function ($constraint) {
        $constraint->aspectRatio();
      })->save($listingPath . '/' . $input['imagename'],100);

      $img->fit(200, null, function ($constraint) {
        $constraint->aspectRatio();
      })->save($thumbPath . '/' . $input['imagename'],100);
    }

    $img->destroy();
    return $input['imagename'];
  }
  


  public function unlinkImage($imagename)
  {
    $thumbPath = public_path('images/thumbnail/') . $imagename;
    $mainPath = public_path('images/main/') . $imagename;
    $listingPath = public_path('images/listing/') . $imagename;
    if (file_exists($thumbPath))
      unlink($thumbPath);
    if (file_exists($mainPath))
      unlink($mainPath);
    if (file_exists($listingPath))
      unlink($listingPath);
    return;
  }
}
