create extension if not exists pgcrypto;

create or replace function public.lapit_is_admin()
returns boolean
language sql
stable
security definer
set search_path = public
as $$
    select exists (
        select 1
        from public.user_roles
        where user_id = auth.uid()
          and lower(role) = 'admin'
    );
$$;

revoke all on function public.lapit_is_admin() from public;
grant execute on function public.lapit_is_admin() to anon, authenticated;

create table if not exists public.landing_carousel_images (
    slide_key text primary key,
    image_url text,
    details jsonb not null default '{}'::jsonb,
    updated_at timestamptz not null default timezone('utc', now())
);

alter table public.landing_carousel_images
add column if not exists details jsonb not null default '{}'::jsonb;

alter table public.landing_carousel_images enable row level security;

grant select on table public.landing_carousel_images to anon, authenticated;
grant insert, update, delete on table public.landing_carousel_images to authenticated;

drop policy if exists "Landing carousel images are viewable by everyone" on public.landing_carousel_images;
create policy "Landing carousel images are viewable by everyone"
on public.landing_carousel_images
for select
using (true);

drop policy if exists "Admins can insert landing carousel images" on public.landing_carousel_images;
create policy "Admins can insert landing carousel images"
on public.landing_carousel_images
for insert
to authenticated
with check (public.lapit_is_admin());

drop policy if exists "Admins can update landing carousel images" on public.landing_carousel_images;
create policy "Admins can update landing carousel images"
on public.landing_carousel_images
for update
to authenticated
using (public.lapit_is_admin())
with check (public.lapit_is_admin());

drop policy if exists "Admins can delete landing carousel images" on public.landing_carousel_images;
create policy "Admins can delete landing carousel images"
on public.landing_carousel_images
for delete
to authenticated
using (public.lapit_is_admin());

insert into storage.buckets (id, name, public, file_size_limit, allowed_mime_types)
values (
    'landing-carousel-images',
    'landing-carousel-images',
    true,
    5242880,
    array['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml']
)
on conflict (id) do nothing;

drop policy if exists "Public can view landing carousel images" on storage.objects;
create policy "Public can view landing carousel images"
on storage.objects
for select
using (bucket_id = 'landing-carousel-images');

drop policy if exists "Admins can upload landing carousel images" on storage.objects;
create policy "Admins can upload landing carousel images"
on storage.objects
for insert
to authenticated
with check (
    bucket_id = 'landing-carousel-images'
    and public.lapit_is_admin()
);

drop policy if exists "Admins can update landing carousel images in storage" on storage.objects;
create policy "Admins can update landing carousel images in storage"
on storage.objects
for update
to authenticated
using (
    bucket_id = 'landing-carousel-images'
    and public.lapit_is_admin()
)
with check (
    bucket_id = 'landing-carousel-images'
    and public.lapit_is_admin()
);

drop policy if exists "Admins can delete landing carousel images from storage" on storage.objects;
create policy "Admins can delete landing carousel images from storage"
on storage.objects
for delete
to authenticated
using (
    bucket_id = 'landing-carousel-images'
    and public.lapit_is_admin()
);
