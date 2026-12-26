docker compose exec \
  -e DB_HOST=aws-1-ap-southeast-1.pooler.supabase.com \
  -e DB_PORT=5432 \
  -e DB_DATABASE=postgres \
  -e DB_USERNAME=postgres.cluitqpjcfuyxskvkqxb\
  -e DB_PASSWORD='NBDTT67766677' \
  -e DB_SSLMODE=require \
  app php artisan tinker --execute='App\Models\User::factory(20)->create();'