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

create table if not exists public.landing_partner_items (
    partner_key text primary key,
    image_url text,
    details jsonb not null default '{}'::jsonb,
    sort_order integer not null default 0,
    updated_at timestamptz not null default timezone('utc', now())
);

alter table public.landing_partner_items
add column if not exists image_url text;

alter table public.landing_partner_items
add column if not exists details jsonb not null default '{}'::jsonb;

alter table public.landing_partner_items
add column if not exists sort_order integer not null default 0;

alter table public.landing_partner_items
add column if not exists updated_at timestamptz not null default timezone('utc', now());

alter table public.landing_partner_items enable row level security;

grant select on table public.landing_partner_items to anon, authenticated;
grant insert, update, delete on table public.landing_partner_items to authenticated;

drop policy if exists "Landing partners are viewable by everyone" on public.landing_partner_items;
create policy "Landing partners are viewable by everyone"
on public.landing_partner_items
for select
using (true);

drop policy if exists "Admins can insert landing partners" on public.landing_partner_items;
create policy "Admins can insert landing partners"
on public.landing_partner_items
for insert
to authenticated
with check (public.lapit_is_admin());

drop policy if exists "Admins can update landing partners" on public.landing_partner_items;
create policy "Admins can update landing partners"
on public.landing_partner_items
for update
to authenticated
using (public.lapit_is_admin())
with check (public.lapit_is_admin());

drop policy if exists "Admins can delete landing partners" on public.landing_partner_items;
create policy "Admins can delete landing partners"
on public.landing_partner_items
for delete
to authenticated
using (public.lapit_is_admin());

insert into storage.buckets (id, name, public, file_size_limit, allowed_mime_types)
values (
    'landing-partner-images',
    'landing-partner-images',
    true,
    5242880,
    array['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml']
)
on conflict (id) do nothing;

drop policy if exists "Public can view landing partner images" on storage.objects;
create policy "Public can view landing partner images"
on storage.objects
for select
using (bucket_id = 'landing-partner-images');

drop policy if exists "Admins can upload landing partner images" on storage.objects;
create policy "Admins can upload landing partner images"
on storage.objects
for insert
to authenticated
with check (
    bucket_id = 'landing-partner-images'
    and public.lapit_is_admin()
);

drop policy if exists "Admins can update landing partner images in storage" on storage.objects;
create policy "Admins can update landing partner images in storage"
on storage.objects
for update
to authenticated
using (
    bucket_id = 'landing-partner-images'
    and public.lapit_is_admin()
)
with check (
    bucket_id = 'landing-partner-images'
    and public.lapit_is_admin()
);

drop policy if exists "Admins can delete landing partner images from storage" on storage.objects;
create policy "Admins can delete landing partner images from storage"
on storage.objects
for delete
to authenticated
using (
    bucket_id = 'landing-partner-images'
    and public.lapit_is_admin()
);

insert into public.landing_partner_items (partner_key, image_url, details, sort_order)
values
(
    'bir',
    'image_partners/Bureau_of_Internal_Revenue_BIR.svg.webp',
    jsonb_build_object(
        'kicker', 'Public Sector',
        'name', 'Bureau of Internal Revenue',
        'description', 'Experience aligned with structured operational requirements, accountability, and dependable support environments.',
        'featured', true
    ),
    10
),
(
    'davao-international-airport',
    'image_partners/images.webp',
    jsonb_build_object(
        'kicker', 'Transport Hub',
        'name', 'Davao International Airport',
        'description', 'Operational exposure to high-traffic service spaces where uptime, clarity, and practical deployment matter.',
        'featured', false
    ),
    20
),
(
    'abreeza',
    'image_partners/images-2.webp',
    jsonb_build_object(
        'kicker', 'Retail',
        'name', 'Abreeza',
        'description', 'Retail and customer-facing deployment contexts that benefit from cleaner operations, service flow, and support readiness.',
        'featured', false
    ),
    30
),
(
    'sm',
    'image_partners/images-removebg-preview-6.webp',
    jsonb_build_object(
        'kicker', 'Commercial Site',
        'name', 'SM',
        'description', 'Commercial-site familiarity that supports hardware, software, and service coordination in active business environments.',
        'featured', false
    ),
    40
)
on conflict (partner_key) do nothing;
